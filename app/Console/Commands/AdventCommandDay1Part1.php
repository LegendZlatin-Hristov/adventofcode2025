<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Contracts\Filesystem\FileNotFoundException;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Log;

class AdventCommandDay1Part1 extends Command
{
    private const string UP = 'up';
    private const string DOWN = 'down';
    private const int STARTING_POSITION = 50;

    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:advent-command:day1:part1';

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
            [$position, $dials] = File::lines(storage_path('inputs/day1/input2.txt'))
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

        $position = $this->getPosition($distance, $position, $direction);

        $dials += floor($distance / 100);
        if (0 === $position) {
            $dials++;
        }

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
}
