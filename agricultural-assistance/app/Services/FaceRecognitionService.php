<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FaceRecognitionService
{
    private function client()
    {
        $url = rtrim(config('services.face_recognition.url'), '/');
        $apiKey = config('services.face_recognition.api_key');

        if (empty($apiKey)) {
            throw new RuntimeException(
                'Face recognition API key is not configured.'
            );
        }

        return Http::baseUrl($url)
            ->withHeaders([
                'X-API-Key' => $apiKey,
            ])
            ->timeout((int) config('services.face_recognition.timeout', 30))
            ->acceptJson();
    }


    public function scanId(
        UploadedFile $image,
        string $idType
    ): array {
        return $this->sendImage('/api/v1/ids/ocr', [
            'file' => $image,
            'id_type' => $idType,
        ]);
    }

    public function extractFace(UploadedFile $image): array
    {
        return $this->sendImage('/api/v1/faces/extract', [
            'file' => $image,
        ]);
    }

    public function compareFaces(
        UploadedFile $firstImage,
        UploadedFile $secondImage
    ): array {
        return $this->sendImage('/api/v1/faces/compare', [
            'first_image' => $firstImage,
            'second_image' => $secondImage,
        ]);
    }


    private function sendImage(string $endpoint, array $images): array
    {
        try {
            $request = $this->client();
            $data = [];

            foreach ($images as $field => $value) {
                if ($value instanceof UploadedFile) {
                    $request->attach(
                        $field,
                        file_get_contents($value->getRealPath()),
                        $value->getClientOriginalName(),
                        ['Content-Type' => $value->getMimeType()]
                    );
                } else {
                    $data[$field] = $value;
                }
            }

            return $request->post($endpoint, $data)
                ->throw()
                ->json();

        } catch (ConnectionException $exception) {
            throw new RuntimeException(
                'Unable to connect to the face recognition service.',
                0,
                $exception
            );
        } catch (RequestException $exception) {
            throw new RuntimeException(
                'The face recognition service rejected the request: '
                . $exception->response->body(),
                0,
                $exception
            );
        }
    }

}
