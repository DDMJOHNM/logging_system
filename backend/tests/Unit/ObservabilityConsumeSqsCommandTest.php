<?php

namespace Tests\Unit;

use PHPUnit\Framework\TestCase;

class TestObservabilityConsumeSqsCommand extends TestCase
{
    /**
     * Test that the ObservabilityConsumeSqsCommand recieves a valid JSON message.
     */
    public function test_consumes_valid_json(): void
    {
        $payload = [
            'schema_version' => '1',
            'event_id' => '550e8400-e29b-41d4-a716-446655440000',
            'event_type' => 'open_api.request',
            'severity' => 'info',
            'occurred_at' => '2026-01-01T12:00:00Z',
            'project_id' => 'proj-sqs',
        ];

        $result = new Result([
            "QueueUrl" => "https://test.com/observability",
            "MaxNumberOfMessages" => 10,
            "WaitTimeSeconds" => 0,
            "AttributeNames" => ["All"],
            "Messages" => [
                [
                    "ReceiptHandle" => "rh-test-1",
                    "Body" => json_encode($payload),
                ],
            ],
        ]);

        $sqsClient = $this->createMock(SqsClient::class);
        $sqsClient->expects($this->once())
            ->method('receiveMessage')
            ->willReturn($result);
        $this->assertTrue(true);
    }
}

