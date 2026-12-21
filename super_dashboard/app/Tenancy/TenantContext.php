<?php

namespace App\Tenancy;

use App\Models\Agency;

/**
 * Holds the agency (tenant) the current request / job is running for.
 *
 * Bound as a scoped singleton so it is reset between requests and queued jobs.
 */
final class TenantContext
{
    private ?Agency $agency = null;

    private bool $preview = false;

    public function set(Agency $agency, bool $preview = false): void
    {
        $this->agency = $agency;
        $this->preview = $preview;
    }

    public function forget(): void
    {
        $this->agency = null;
        $this->preview = false;
    }

    public function check(): bool
    {
        return $this->agency !== null;
    }

    public function agency(): ?Agency
    {
        return $this->agency;
    }

    public function agencyOrFail(): Agency
    {
        return $this->agency ?? throw new \LogicException('No tenant has been resolved for this request.');
    }

    public function id(): ?int
    {
        return $this->agency?->getKey();
    }

    /** Preview mode renders unpublished draft content and must never be indexed. */
    public function isPreview(): bool
    {
        return $this->preview;
    }

    /**
     * Run a callback with NO tenant resolved (e.g. while creating a brand-new agency),
     * restoring the previous context afterwards.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public function withoutTenant(callable $callback): mixed
    {
        [$previousAgency, $previousPreview] = [$this->agency, $this->preview];
        $this->forget();

        try {
            return $callback();
        } finally {
            $this->agency = $previousAgency;
            $this->preview = $previousPreview;
        }
    }

    /**
     * Run a callback as the given agency, restoring the previous context afterwards.
     *
     * @template T
     *
     * @param  callable(): T  $callback
     * @return T
     */
    public function run(Agency $agency, callable $callback, bool $preview = false): mixed
    {
        [$previousAgency, $previousPreview] = [$this->agency, $this->preview];
        $this->set($agency, $preview);

        try {
            return $callback();
        } finally {
            $this->agency = $previousAgency;
            $this->preview = $previousPreview;
        }
    }
}
