<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class AdventCommandDay1Part2 extends Command
{
    private const string UP = 'up';
    private const string DOWN = 'down';
    private const int STARTING_POSITION = 50;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:advent-command:day1:part2';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        try {
            [$position, $dials] = File::lines(storage_path('inputs/day1/input.txt'))
                ->reduce(
                    fn ($carry, $line) => $this->calculate($carry, $line),
                    [self::STARTING_POSITION, 0]
                );
        } catch (FileNotFoundException $e) {
            Log::error($e->getMessage());

            return Command::FAILURE;
        }

        $this->info("Found {$dials} dials, last position is $position");

        return Command::SUCCESS;
    }

    private function calculate(array $carry, $line): array
    {
        [$position, $dials] = $carry;

        $distance = intval(substr($line, 1));
        $direction = str_starts_with($line, 'R') ? self::UP : self::DOWN;

        if (self::UP === $direction) {
            $dials += $this->countZerosRight($position, $distance);
        } else {
            $dials += $this->countZerosLeft($position, $distance);
        }

        $position = $this->getPosition($distance, $position, $direction);

        $this->info("Position: $position, Dials: $dials, Direction: $direction, Distance: $distance");

        return [$position, $dials];
    }

    private function getPosition(int $distance, int $position, string $direction = self::UP): int
    {
        if (self::UP === $direction) {
            $position = ($position + $distance) % 100;
        } else {
            $position = ($position - $distance + 100) % 100;
            if (0 > $position) {
                $position += 100;
            }
        }

        return $position;
    }

    private function countZerosRight(int $position, int $distance): int
    {
        $first = $position === 0 ? 100 : 100 - $position;

        if ($distance < $first) {
            return 0;
        }

        return 1 + intdiv($distance - $first, 100);
    }

    private function countZerosLeft(int $position, int $distance): int
    {
        if ($position === 0) {
            $first = 100;
        } else {
            $first = $position;
        }

        if ($distance < $first) {
            return 0;
        }

        return 1 + intdiv($distance - $first, 100);
    }
}
