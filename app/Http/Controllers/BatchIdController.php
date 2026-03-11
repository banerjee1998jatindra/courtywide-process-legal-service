<?php

namespace App\Http\Controllers;

use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use InvalidArgumentException;

class BatchIdController extends Controller
{
    public static function getNextBatchId($type)
    {
        $batch = DB::table('batch_ids')->first();

        if (!$batch) {
            // Initialize the batch table if empty
            DB::table('batch_ids')->insert(['post_batch_id' => 10000, 'pay_batch_id' => 10000, 'statement_batch_id' => 10000, 'created_at' => Carbon::now(), 'updated_at' => Carbon::now()]);
            $batch = DB::table('batch_ids')->first();
        }

        if ($type === 'post') {
            $nextBatchId = $batch->post_batch_id + 1;
            DB::table('batch_ids')->update(['post_batch_id' => $nextBatchId, 'updated_at' => Carbon::now()]);
        } elseif ($type === 'pay') {
            $nextBatchId = $batch->pay_batch_id + 1;
            DB::table('batch_ids')->update(['pay_batch_id' => $nextBatchId, 'updated_at' => Carbon::now()]);
        } elseif ($type === 'statement') {
            $nextBatchId = $batch->statement_batch_id + 1;
            DB::table('batch_ids')->update(['statement_batch_id' => $nextBatchId, 'updated_at' => Carbon::now()]);
        } else {
            throw new InvalidArgumentException('Invalid batch type specified.');
        }

        return $nextBatchId;
    }
}
