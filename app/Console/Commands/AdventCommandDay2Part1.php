<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class AdventCommandDay2Part1 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:advent-command:day2:part1';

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
        $line = File::get(storage_path('inputs/day2/input.txt'));

        $ranges = explode(',', $line);

//        $ranges = [
//            '11-22', // 11,22
//            '95-115', // 99
//            '998-1012', // 1010
//            '1188511880-1188511890', // 1188511885.
//            '222220-222224', // 222222.
//            '1698522-1698528', //
//            '446443-446449', //446446.
//            '38593856-38593862', // 38593859.
//        ];

        $totals = 0;

        foreach ($ranges as $range) {
            [$from, $to] = explode('-', $range);

            $this->info("$from-$to");

            for ($i = $from; $i <= $to; $i++) {
                $length = strlen($i);
                if ($length % 2 === 0) {
                    [$a, $b] = str_split($i, $length/2);
                    if ($a === $b) {
                        $this->info("$i is palindrome");
                        $totals += $i;
                    }
                }
            }
        }

        $this->info("Total: $totals");

        return Command::SUCCESS;
    }
}
