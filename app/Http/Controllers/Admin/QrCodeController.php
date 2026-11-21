<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Endroid\QrCode\Encoding\Encoding;
use Endroid\QrCode\ErrorCorrectionLevel;
use Endroid\QrCode\QrCode;
use Endroid\QrCode\RoundBlockSizeMode;
use Endroid\QrCode\Writer\SvgWriter;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;

class QrCodeController extends Controller
{
    /**
     * Allowlisted QR destinations: key => [label, route name].
     *
     * @var array<string, array{label: string, route: string}>
     */
    private const TARGETS = [
        'home' => ['label' => 'Home Page', 'route' => 'public.home'],
        'login' => ['label' => 'Login', 'route' => 'login'],
        'register' => ['label' => 'Register', 'route' => 'register'],
        'training' => ['label' => 'Training Programs', 'route' => 'public.training'],
        'how-to-enroll' => ['label' => 'How to Enroll', 'route' => 'public.how-to-enroll'],
        'contact' => ['label' => 'Contact', 'route' => 'public.contact'],
        'about' => ['label' => 'About', 'route' => 'public.about'],
        'branches' => ['label' => 'Branches', 'route' => 'public.branches'],
    ];

    public function index(): View
    {
        $options = collect(self::TARGETS)
            ->mapWithKeys(fn (array $target, string $key): array => [$key => $target['label']])
            ->all();

        $urls = collect(self::TARGETS)
            ->mapWithKeys(fn (array $target, string $key): array => [$key => route($target['route'], absolute: true)])
            ->all();

        return view('admin.qr-codes.index', [
            'options' => $options,
            'urls' => $urls,
            'defaultTarget' => 'home',
        ]);
    }

    public function image(Request $request, string $target): Response
    {
        if (! array_key_exists($target, self::TARGETS)) {
            throw new NotFoundHttpException('Unknown QR target.');
        }

        $url = route(self::TARGETS[$target]['route'], absolute: true);

        $qrCode = new QrCode(
            data: $url,
            encoding: new Encoding('UTF-8'),
            errorCorrectionLevel: ErrorCorrectionLevel::Medium,
            size: 400,
            margin: 16,
            roundBlockSizeMode: RoundBlockSizeMode::Margin,
        );

        // SvgWriter avoids the GD extension requirement of PngWriter while remaining printable and scannable.
        $result = (new SvgWriter)->write($qrCode);
        $svg = $result->getString();

        $headers = [
            'Content-Type' => $result->getMimeType(),
            'Cache-Control' => 'no-store, no-cache, must-revalidate',
        ];

        if ($request->boolean('download')) {
            $filename = 'techtalk-qr-'.$target.'.svg';
            $headers['Content-Disposition'] = 'attachment; filename="'.$filename.'"';
        }

        return response($svg, 200, $headers);
    }
}
