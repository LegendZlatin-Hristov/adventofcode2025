<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class AdventCommandDay2Part2 extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:advent-command';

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

        $totals = 0;

        foreach ($ranges as $range) {
            [$from, $to] = explode('-', $range);

            $this->info("$from-$to");

            for ($num = $from; $num <= $to; $num++) {
                $length = strlen($num); // 111 , 3

                for ($part = 1; $part <= floor($length / 2); $part++) {
                    $validate = (int)str_repeat(substr($num, 0, $part), $length / $part);

                    if ((int)$num === $validate) {
                        $totals += $num;
                        $this->info("$num is invalid");

                        break;
                    }
                }
            }
        }

        $this->info("Total: $totals");

        return Command::SUCCESS;
    }
}
