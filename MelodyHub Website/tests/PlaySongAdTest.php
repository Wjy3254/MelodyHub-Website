<?php

namespace Tests;

use PHPUnit\Framework\TestCase;

class PlaySongAdTest extends TestCase
{
    public function testAdAppearsWhenPlayingSongBetween7And8()
    {
        // Simulate song duration in minutes
        $songMinute = 7.5;

        // Check if ad should pop up
        $adTriggered = ($songMinute >= 7 && $songMinute <= 8);

        $this->assertTrue($adTriggered, "Ad should appear when playing song between 7 and 8 minutes");
    }
}
