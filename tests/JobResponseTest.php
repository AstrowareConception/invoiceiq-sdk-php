<?php

declare(strict_types=1);

namespace InvoiceIQ\SDK\Tests;

use PHPUnit\Framework\TestCase;
use InvoiceIQ\SDK\DTO\JobResponse;

class JobResponseTest extends TestCase
{
    public function testCanCreateFromArray(): void
    {
        $data = [
            'id' => 'job-123',
            'status' => 'completed',
            'downloadUrl' => 'https://example.com/download',
            'reportDownloadUrl' => 'https://example.com/report',
        ];

        $job = JobResponse::fromArray($data);

        $this->assertEquals('job-123', $job->id);
        $this->assertEquals('completed', $job->status);
        $this->assertEquals('https://example.com/download', $job->downloadUrl);
        $this->assertEquals('https://example.com/report', $job->reportDownloadUrl);
    }

    public function testIsCompleted(): void
    {
        $job = new JobResponse(id: '123', status: 'completed');
        $this->assertTrue($job->isCompleted());

        $job = new JobResponse(id: '123', status: 'pending');
        $this->assertFalse($job->isCompleted());
    }

    public function testIsFailed(): void
    {
        $job = new JobResponse(id: '123', status: 'failed');
        $this->assertTrue($job->isFailed());

        $job = new JobResponse(id: '123', status: 'completed');
        $this->assertFalse($job->isFailed());
    }

    public function testIsPending(): void
    {
        $job = new JobResponse(id: '123', status: 'pending');
        $this->assertTrue($job->isPending());

        $job = new JobResponse(id: '123', status: 'processing');
        $this->assertTrue($job->isPending());

        $job = new JobResponse(id: '123', status: 'completed');
        $this->assertFalse($job->isPending());
    }

    public function testHandlesJobIdAlias(): void
    {
        $data = ['jobId' => 'job-456', 'status' => 'pending'];
        $job = JobResponse::fromArray($data);
        $this->assertEquals('job-456', $job->id);
    }
}
