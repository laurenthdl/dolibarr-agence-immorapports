<?php
declare(strict_types=1);

require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../../class/immorapports.class.php';

class ImmoRapportsTest extends PHPUnit\Framework\TestCase
{
    private DoliDB $db;

    protected function setUp(): void
    {
        $this->db = new DoliDB();
    }

    /** @test */
    public function rapportClassShouldExist(): void
    {
        $this->assertTrue(class_exists('ImmoRapportConfig'));
    }

    /** @test */
    public function rapportShouldHaveDefaultFilters(): void
    {
        $rapport = new ImmoRapportConfig($this->db);

        $filters = $rapport->getDefaultFilters();

        $this->assertIsArray($filters);
    }

    /** @test */
    public function rapportShouldKnowIfGraphEnabled(): void
    {
        $rapport = new ImmoRapportConfig($this->db);
        $rapport->graphique = 1;

        $this->assertTrue($rapport->isGraphiqueEnabled());
    }

    /** @test */
    public function rapportShouldKnowIfAutoSendEnabled(): void
    {
        $rapport = new ImmoRapportConfig($this->db);
        $rapport->envoi_auto = 1;

        $this->assertTrue($rapport->shouldSendAuto());
    }
}
