<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class StudyAssistantService
{
    private $httpClient;

    public function __construct(HttpClientInterface $httpClient)
    {
        $this->httpClient = $httpClient;
    }

    public function getDailyTip(): string
    {
        try {
            $response = $this->httpClient->request('GET', 'https://api.adviceslip.com/advice');
            $data = $response->toArray();
            return $data['slip']['advice'] ?? 'Keep pushing forward! Consistency is key to mastering any subject.';
        } catch (\Exception $e) {
            return 'Stay focused and organized. A well-planned study session is twice as effective!';
        }
    }

    public function getEducationalFact(): string
    {
        try {
            $response = $this->httpClient->request('GET', 'https://uselessfacts.jsph.pl/api/v2/facts/random?language=en');
            $data = $response->toArray();
            return $data['text'] ?? 'Learning new things creates new connections in your brain.';
        } catch (\Exception $e) {
            return 'Your brain is a muscle—the more you use it, the stronger it gets!';
        }
    }
}
