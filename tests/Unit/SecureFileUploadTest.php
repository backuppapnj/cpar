<?php

use App\Rules\SecureFileUpload;
use Illuminate\Http\UploadedFile;
use Tests\TestCase;

uses(TestCase::class);

beforeEach(function () {
    $this->rule = new SecureFileUpload;
});

describe('SecureFileUpload validation', function () {
    it('accepts valid PDF file', function () {
        $content = "%PDF-1.4\n%����\n1 0 obj\n<<\n/Type /Catalog\n/Pages 2 0 R\n>>\nendobj\n2 0 obj\n<<\n/Type /Pages\n/Kids [3 0 R]\n/Count 1\n>>\nendobj\n3 0 obj\n<<\n/Type /Page\n/Parent 2 0 R\n/Resources <<\n/Font <<\n/F1 4 0 R\n>>\n>>\n/MediaBox [0 0 612 792]\n/Contents 5 0 R\n>>\nendobj";
        $file = UploadedFile::fake()->createWithContent('document.pdf', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeFalse();
    });

    it('rejects executable file disguised as PDF', function () {
        $content = "%PDF-1.4\n<?php system('rm -rf /'); ?>\nmalicious content";
        $file = UploadedFile::fake()->createWithContent('malicious.pdf', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeTrue();
    });

    it('rejects file with wrong magic bytes', function () {
        $content = 'This is not a PDF file';
        $file = UploadedFile::fake()->createWithContent('fake.pdf', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeTrue();
    });

    it('rejects file larger than 5MB', function () {
        // Create a 6MB file
        $content = str_repeat('A', 6 * 1024 * 1024);
        $file = UploadedFile::fake()->createWithContent('large.pdf', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeTrue();
    });

    it('rejects unsupported file extension', function () {
        $content = 'MZ executable content';
        $file = UploadedFile::fake()->createWithContent('malware.exe', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeTrue();
    });

    it('accepts valid JPEG image', function () {
        // JPEG magic bytes: FF D8 FF E0
        $content = hex2bin('FFD8FFE000104A46494600010100000100010000').str_repeat("\x00", 100);
        $file = UploadedFile::fake()->createWithContent('image.jpg', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeFalse();
    });

    it('accepts valid PNG image', function () {
        // PNG magic bytes: 89 50 4E 47
        $content = hex2bin('89504E470D0A1A0A0000000D49484452').str_repeat("\x00", 100);
        $file = UploadedFile::fake()->createWithContent('image.png', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeFalse();
    });

    it('accepts valid DOCX file', function () {
        // DOCX magic bytes: 50 4B 03 04 (ZIP signature)
        $content = hex2bin('504B03041400000008').str_repeat("\x00", 100);
        $file = UploadedFile::fake()->createWithContent('document.docx', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeFalse();
    });

    it('rejects polyglot JPEG-PHP file', function () {
        // Create a polyglot file that's both JPEG and PHP
        $content = hex2bin('FFD8FFE000104A46494600010100000100010000').'<?php phpinfo(); ?>';
        $file = UploadedFile::fake()->createWithContent('polyglot.jpg', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeTrue();
    });

    it('rejects file with shell commands', function () {
        $content = "%PDF-1.4\n#!/bin/bash\nsystem('malicious command')";
        $file = UploadedFile::fake()->createWithContent('script.pdf', $content);

        $failed = false;
        $this->rule->validate('attachment', $file, function ($message) use (&$failed) {
            $failed = true;
        });

        expect($failed)->toBeTrue();
    });
});
