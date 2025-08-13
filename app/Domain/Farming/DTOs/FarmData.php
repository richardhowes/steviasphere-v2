<?php

declare(strict_types=1);

namespace App\Domain\Farming\DTOs;

class FarmData
{
    public function __construct(
        public string $name,
        public string $code,
        public int $ownerId,
        public string $location,
        public ?float $latitude = null,
        public ?float $longitude = null,
        public float $totalArea = 0,
        public float $cultivableArea = 0,
        public string $status = 'active',
        public ?string $contactPerson = null,
        public ?string $contactPhone = null,
        public ?string $contactEmail = null,
        public ?string $notes = null,
    ) {}

    public static function fromArray(array $data): self
    {
        return new self(
            name: $data['name'],
            code: $data['code'],
            ownerId: $data['owner_id'],
            location: $data['location'],
            latitude: $data['latitude'] ?? null,
            longitude: $data['longitude'] ?? null,
            totalArea: $data['total_area'] ?? 0,
            cultivableArea: $data['cultivable_area'] ?? 0,
            status: $data['status'] ?? 'active',
            contactPerson: $data['contact_person'] ?? null,
            contactPhone: $data['contact_phone'] ?? null,
            contactEmail: $data['contact_email'] ?? null,
            notes: $data['notes'] ?? null,
        );
    }

    public function toArray(): array
    {
        return [
            'name' => $this->name,
            'code' => $this->code,
            'owner_id' => $this->ownerId,
            'location' => $this->location,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'total_area' => $this->totalArea,
            'cultivable_area' => $this->cultivableArea,
            'status' => $this->status,
            'contact_person' => $this->contactPerson,
            'contact_phone' => $this->contactPhone,
            'contact_email' => $this->contactEmail,
            'notes' => $this->notes,
        ];
    }
}