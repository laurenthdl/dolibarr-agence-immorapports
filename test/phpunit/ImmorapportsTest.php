<?php
declare(strict_types=1);
require_once __DIR__ . '/bootstrap.php';
require_once __DIR__ . '/../../class/immo_rapport_kpi.class.php';
class ImmorapportsTest extends PHPUnit\Framework\TestCase {
    /** @test */ public function classShouldExist(): void { $this->assertTrue(class_exists('ImmorapportsObject')); }
    /** @test */ public function uiFilesShouldExist(): void { $this->assertFileExists(__DIR__ . '/../../index.php'); $this->assertFileExists(__DIR__ . '/../../card.php'); }
}
