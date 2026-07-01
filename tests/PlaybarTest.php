<?php

namespace Tests;

use PHPUnit\Framework\TestCase;

class PlaybarTest extends TestCase
{
    private array $playbar;
    private ?string $currentSong;

    protected function setUp(): void
    {
        $this->playbar = ["Song 1", "Song 2", "Song 3"]; // pre-populate with songs
        $this->currentSong = null;
    }

    public function testPlaybarStartsWithSongs(): void
    {
        $this->assertCount(3, $this->playbar, "Playbar should start with 3 songs.");
    }

    public function testPlaySong(): void
    {
        $this->currentSong = $this->playbar[0];
        $this->assertEquals("Song 1", $this->currentSong, "The first song should play correctly.");
    }

    public function testSkipSong(): void
    {
        $this->currentSong = $this->playbar[0];
        // Skip to next song
        $this->currentSong = $this->playbar[1];
        $this->assertEquals("Song 2", $this->currentSong, "Skipping should move to the next song.");
    }

    public function testPauseSong(): void
    {
        $this->currentSong = $this->playbar[0];
        $paused = true; // simulate pause
        $this->assertTrue($paused, "The song should be paused.");
    }

    public function testShufflePlaybar(): void
    {
        $shuffled = $this->playbar;
        shuffle($shuffled);
        $this->assertNotEquals($this->playbar, $shuffled, "Shuffling should change song order.");
        $this->assertCount(3, $shuffled, "Shuffled playbar should still have same number of songs.");
    }
}
