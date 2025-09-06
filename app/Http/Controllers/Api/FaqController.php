<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\FAQ;
use App\Traits\ApiResponse;
use Illuminate\Http\Request;


class FaqController extends Controller
{
    use ApiResponse;

    /**
     * Fetch FAQs
     *
     * @return \Illuminate\Http\JsonResponse  JSON response with success or error.
     */
    public function FaqAll()
    {
        $faq = FAQ::where('status', 'active')->get();


        // return $faq;

        if ($faq->isEmpty()) {
            return $this->error([], 'Faq not found', 200);
        }

        return $this->success($faq, 'Faq fetch Successful!', 200);
    }
}
