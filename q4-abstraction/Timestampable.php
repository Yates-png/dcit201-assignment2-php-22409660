<?php
declare(strict_types=1);

// Name: Harry Philip Yates
// Student ID: 22409660
// Question 4: Abstraction

trait Timestampable
{
    private string $createdAt;

    public function setCreatedAt(): void
    {
        $this->createdAt = date("Y-m-d H:i:s");
    }

    public function getCreatedAt(): string
    {
        return $this->createdAt;
    }
}
