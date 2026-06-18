<?php
class RedirectHelper {
    public static function to(string $url): void {
        header("Location: " . BASE_URL . '/' . ltrim($url, '/'));
        exit;
    }

    public static function toUrl(string $url): void {
        header("Location: " . $url);
        exit;
    }

    public static function back(): void {
        $ref = $_SERVER['HTTP_REFERER'] ?? BASE_URL;
        header("Location: " . $ref);
        exit;
    }

    public static function with(string $key, string $message): self {
        SessionHelper::setFlash($key, $message);
        return new self();
    }

    public static function withSuccess(string $url, string $message): void {
        SessionHelper::setFlash('success', $message);
        self::to($url);
    }

    public static function withError(string $url, string $message): void {
        SessionHelper::setFlash('error', $message);
        self::to($url);
    }
}
