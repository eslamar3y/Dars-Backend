<?php

namespace App\Services;

use App\Models\Course;
use App\Models\Enrollment;
use App\Models\Payment;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Stripe\StripeClient;

class PaymentService
{
    private StripeClient $stripe;

    public function __construct()
    {
        $this->stripe = new StripeClient(config('services.stripe.secret'));
    }

    public function createCheckoutSession(User $student, Course $course): array
    {
        if (!$student->stripe_customer_id) {
            $customer = $this->stripe->customers->create([
                'email' => $student->email,
                'name' => $student->name,
            ]);
            $student->update(['stripe_customer_id' => $customer->id]);
        }

        $amountInCents = (int)($course->price * 100);

        $session = $this->stripe->checkout->sessions->create([
            'mode' => 'payment',
            'customer' => $student->stripe_customer_id,
            'line_items' => [[
                'price_data' => [
                    'currency' => 'usd',
                    'product_data' => ['name' => $course->title],
                    'unit_amount' => $amountInCents,
                ],
                'quantity' => 1,
            ]],
            'metadata' => [
                'student_id' => $student->id,
                'course_id' => $course->id,
            ],
            'success_url' => config('app.frontend_url') . '/my-courses?session_id={CHECKOUT_SESSION_ID}',
            'cancel_url' => config('app.frontend_url') . '/courses/' . $course->id . '?canceled=true',
        ]);

        Payment::create([
            'student_id' => $student->id,
            'course_id' => $course->id,
            'stripe_session_id' => $session->id,
            'amount' => $course->price,
            'status' => 'pending',
        ]);

        return [
            'url' => $session->url,
            'session_id' => $session->id,
        ];
    }

    public function handleWebhook(string $payload, string $signature): void
    {
        $event = \Stripe\Webhook::constructEvent(
            $payload,
            $signature,
            config('services.stripe.webhook_secret')
        );

        match ($event->type) {
            'checkout.session.completed' => $this->handleSessionCompleted($event->data->object),
            'checkout.session.expired' => $this->handleSessionExpired($event->data->object),
            default => null,
        };
    }

    private function handleSessionCompleted(object $session): void
    {
        if ($session->payment_status !== 'paid') {
            return;
        }

        $payment = Payment::where('stripe_session_id', $session->id)->first();

        if (!$payment) {
            return;
        }

        DB::transaction(function () use ($payment, $session) {
            $payment->update([
                'status' => 'completed',
                'stripe_payment_intent_id' => $session->payment_intent,
            ]);

            Enrollment::firstOrCreate([
                'student_id' => $payment->student_id,
                'course_id' => $payment->course_id,
            ], [
                'enrolled_at' => now(),
            ]);
        });
    }

    private function handleSessionExpired(object $session): void
    {
        Payment::where('stripe_session_id', $session->id)
            ->update(['status' => 'failed']);
    }
}
