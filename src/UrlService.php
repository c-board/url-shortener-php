<?php

declare(strict_types=1);

final class UrlService
{
    public function __construct(private readonly PDO $pdo)
    {
    }

    public function shortenUrl(string $longUrl): string
    {
        for ($attempt = 0; $attempt < 5; $attempt++) {
            $shortId = substr($this->uuidV4(), 0, 7);

            try {
                $statement = $this->pdo->prepare('INSERT INTO url (short_id, long_url) VALUES (:short_id, :long_url)');
                $statement->execute([
                    'short_id' => $shortId,
                    'long_url' => $longUrl,
                ]);

                return $shortId;
            } catch (PDOException $exception) {
                if ($exception->getCode() !== '23505') {
                    throw $exception;
                }
            }
        }

        throw new RuntimeException('Unable to generate unique short URL');
    }

    public function getLongUrl(string $shortId): ?string
    {
        $statement = $this->pdo->prepare('SELECT long_url FROM url WHERE short_id = :short_id LIMIT 1');
        $statement->execute(['short_id' => $shortId]);
        $row = $statement->fetch();

        return $row === false ? null : $row['long_url'];
    }

    private function uuidV4(): string
    {
        $data = random_bytes(16);
        $data[6] = chr((ord($data[6]) & 0x0f) | 0x40);
        $data[8] = chr((ord($data[8]) & 0x3f) | 0x80);

        return vsprintf('%s%s-%s-%s-%s-%s%s%s', str_split(bin2hex($data), 4));
    }
}
