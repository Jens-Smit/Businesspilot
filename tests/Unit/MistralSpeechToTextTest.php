<?php

namespace App\Tests\Unit;

use App\Service\Voice\MistralSpeechToText;
use PHPUnit\Framework\Attributes\AllowMockObjectsWithoutExpectations;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpClient\Exception\TransportException;
use Symfony\Contracts\HttpClient\HttpClientInterface;
use Symfony\Contracts\HttpClient\ResponseInterface;

#[AllowMockObjectsWithoutExpectations]
final class MistralSpeechToTextTest extends TestCase
{
    private HttpClientInterface&MockObject $http;
    private string $audioPath;

    protected function setUp(): void
    {
        $this->http = $this->createMock(HttpClientInterface::class);
        $this->audioPath = tempnam(sys_get_temp_dir(), 'stt_test_');
        file_put_contents($this->audioPath, 'fake-audio');
    }

    protected function tearDown(): void
    {
        @unlink($this->audioPath);
    }

    private function adapter(string $apiKey = 'test-key', string $model = 'voxtral-mini-transcribe-3', string $language = ''): MistralSpeechToText
    {
        return new MistralSpeechToText($this->http, $apiKey, $model, $language);
    }

    private function response(int $statusCode, array $data = [], string $rawBody = ''): ResponseInterface&MockObject
    {
        $response = $this->createMock(ResponseInterface::class);
        $response->method('getStatusCode')->willReturn($statusCode);
        $response->method('toArray')->willReturn($data);
        $response->method('getContent')->willReturn($rawBody);

        return $response;
    }

    public function testTranscribeReturnsTextAndSendsMultipartRequest(): void
    {
        $this->http->expects(self::once())
            ->method('request')
            ->with(
                'POST',
                'https://api.mistral.ai/v1/audio/transcriptions',
                self::callback(function (array $options): bool {
                    self::assertSame('Bearer test-key', $options['headers']['Authorization']);
                    self::assertSame('voxtral-mini-transcribe-3', $options['body']['model']);
                    self::assertSame('de', $options['body']['language']);
                    self::assertIsResource($options['body']['file']);
                    $meta = stream_get_meta_data($options['body']['file']);
                    self::assertStringEndsWith('.webm', $meta['uri']);

                    return true;
                }),
            )
            ->willReturn($this->response(200, ['text' => 'Bitte analysiert die Antwortraten.']));

        $text = $this->adapter(language: 'de')->transcribe($this->audioPath, 'audio/webm');

        self::assertSame('Bitte analysiert die Antwortraten.', $text);
    }

    public function testTranscribeOmitsLanguageWhenNotConfigured(): void
    {
        $this->http->expects(self::once())
            ->method('request')
            ->with('POST', self::anything(), self::callback(function (array $options): bool {
                self::assertArrayNotHasKey('language', $options['body']);

                return true;
            }))
            ->willReturn($this->response(200, ['text' => 'Hallo']));

        self::assertSame('Hallo', $this->adapter()->transcribe($this->audioPath, 'audio/wav'));
    }

    public function testTranscribeThrowsWithoutApiKey(): void
    {
        $this->http->expects(self::never())->method('request');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('MISTRAL_API_KEY');

        $this->adapter(apiKey: '')->transcribe($this->audioPath, 'audio/wav');
    }

    public function testTranscribeThrowsOnApiError(): void
    {
        $this->http->method('request')->willReturn($this->response(422, [], '{"message":"unsupported format"}'));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('HTTP 422');

        $this->adapter()->transcribe($this->audioPath, 'audio/wav');
    }

    public function testTranscribeThrowsOnEmptyTranscript(): void
    {
        $this->http->method('request')->willReturn($this->response(200, ['text' => '   ']));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('leer');

        $this->adapter()->transcribe($this->audioPath, 'audio/wav');
    }

    public function testTranscribeWrapsTransportErrors(): void
    {
        $this->http->method('request')->willThrowException(new TransportException('timeout'));

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht erreichbar');

        $this->adapter()->transcribe($this->audioPath, 'audio/wav');
    }

    public function testTranscribeThrowsWhenAudioFileIsMissing(): void
    {
        $this->http->expects(self::never())->method('request');

        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('nicht gefunden');

        $this->adapter()->transcribe('/tmp/gibt-es-nicht.webm', 'audio/webm');
    }
}
