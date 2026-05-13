<?php

namespace Tests\Feature;

use Tests\TestCase;

class LansiaTest extends TestCase
{
    public function test_halaman_lansia_tampil()
    {
        $response = $this->get('/lansia');

        $response->assertStatus(302);
    }

    public function test_halaman_tambah_tampil()
    {
        $response = $this->get('/lansia/create');

        $response->assertStatus(302);
    }
}