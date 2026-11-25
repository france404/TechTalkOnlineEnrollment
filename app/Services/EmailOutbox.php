<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class EmailOutbox
{
    public const CACHE_KEY = 'techtalk.email_outbox';

    public const MAX_MESSAGES = 100;

    /**
     * @return list<array<string, mixed>>
     */
    public function all(): array
    {
        return array_values($this->messages());
    }

    /**
     * @return array<string, mixed>|null
     */
    public function find(string $id): ?array
    {
        return $this->messages()[$id] ?? null;
    }

    public function count(): int
    {
        return count($this->messages());
    }

    public function capture(Email $email): array
    {
        $id = (string) Str::uuid();

        $message = [
            'id' => $id,
            'subject' => $email->getSubject() ?: '(no subject)',
            'from' => $this->formatAddresses($email->getFrom()),
            'to' => $this->formatAddresses($email->getTo()),
            'cc' => $this->formatAddresses($email->getCc()),
            'html' => $email->getHtmlBody() ?? '',
            'text' => $email->getTextBody() ?? '',
            'sent_at' => now()->toIso8601String(),
        ];

        $messages = $this->messages();
        $messages = [$id => $message] + $messages;

        if (count($messages) > self::MAX_MESSAGES) {
            $messages = array_slice($messages, 0, self::MAX_MESSAGES, true);
        }

        $this->store($messages);

        return $message;
    }

    public function clear(): void
    {
        Cache::forget(self::CACHE_KEY);
    }

    /**
     * @return array<string, array<string, mixed>>
     */
    private function messages(): array
    {
        /** @var array<string, array<string, mixed>> $messages */
        $messages = Cache::get(self::CACHE_KEY, []);

        return is_array($messages) ? $messages : [];
    }

    /**
     * @param  array<string, array<string, mixed>>  $messages
     */
    private function store(array $messages): void
    {
        Cache::forever(self::CACHE_KEY, $messages);
    }

    /**
     * @param  list<Address>|null  $addresses
     * @return list<string>
     */
    private function formatAddresses(?array $addresses): array
    {
        if ($addresses === null || $addresses === []) {
            return [];
        }

        return array_values(array_map(
            function (Address $address): string {
                $name = $address->getName();

                return $name !== ''
                    ? "{$name} <{$address->getAddress()}>"
                    : $address->getAddress();
            },
            $addresses,
        ));
    }
}
