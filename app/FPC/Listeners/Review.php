<?php

namespace App\FPC\Listeners;

use Spatie\ResponseCache\Facades\ResponseCache;
use App\Product\Repositories\ProductReviewRepository;

class Review
{
    /**
     * Create a new listener instance.
     *
     * @return void
     */
    public function __construct(protected ProductReviewRepository $productReviewRepository) {}

    /**
     * After review is created.
     *
     * @param  \App\Product\Contracts\Review  $review
     * @return void
     */
    public function afterCreate($review)
    {
        ResponseCache::clear();
    }

    /**
     * After review is updated
     *
     * @param  \App\Product\Contracts\Review  $review
     * @return void
     */
    public function afterUpdate($review)
    {
        ResponseCache::forget('/'.$review->product->url_key);
    }

    /**
     * Before review is deleted
     *
     * @param  \App\Product\Contracts\Review  $review
     * @return void
     */
    public function beforeDelete($reviewId)
    {
        $review = $this->productReviewRepository->find($reviewId);

        ResponseCache::forget('/'.$review->product->url_key);
    }
}
