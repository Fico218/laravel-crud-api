<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StudentApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_students_index_returns_json(): void
    {
        $response = $this->getJson('/api/students');

        $response->assertNotFound()
            ->assertJson([
                'message' => 'No se encontraron estudiantes',
            ]);
    }
}
