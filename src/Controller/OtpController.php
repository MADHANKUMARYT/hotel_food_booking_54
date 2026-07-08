<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Annotation\Route;
use Symfony\Component\Mailer\MailerInterface;
use Symfony\Component\Mime\Email;
use Symfony\Component\HttpFoundation\Session\SessionInterface;

class OtpController extends AbstractController
{
    #[Route('/api/send-otp', name: 'send_otp', methods: ['POST'])]
    public function sendOtp(
        Request $request,
        MailerInterface $mailer,
        SessionInterface $session
    ): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (empty($data['email'])) {
            return $this->json([
                'status' => 'error',
                'message' => 'Email is required'
            ], 400);
        }

        $otp = random_int(100000, 999999);

        $session->set('otp', $otp);
        $session->set('otp_email', $data['email']);

        $email = (new Email())
            ->from('madhankumarm544@gmail.com')
            ->to($data['email'])
            ->subject('Hotel Food Booking OTP')
            ->text("Your OTP is: " . $otp);

        try {

            $mailer->send($email);

            return $this->json([
                'status' => 'success',
                'message' => 'OTP sent successfully'
            ]);

        } catch (\Exception $e) {

            return $this->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);

        }
    }

    #[Route('/api/verify-otp', name: 'verify_otp', methods: ['POST'])]
    public function verifyOtp(
        Request $request,
        SessionInterface $session
    ): JsonResponse
    {
        $data = json_decode($request->getContent(), true);

        if (
            $session->get('otp') == $data['otp'] &&
            $session->get('otp_email') == $data['email']
        ) {

            return $this->json([
                'status' => 'success',
                'message' => 'OTP Verified'
            ]);

        }

        return $this->json([
            'status' => 'error',
            'message' => 'Invalid OTP'
        ], 400);
    }
}