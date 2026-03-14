<?php

namespace App\Shop\Http\Controllers\API;

use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\JsonResource;
use Illuminate\Support\Facades\Event;
use App\MagicAI\Facades\MagicAI;
use App\Product\Repositories\ProductRepository;
use App\Product\Repositories\ProductReviewAttachmentRepository;
use App\Product\Repositories\ProductReviewRepository;
use App\Shop\Http\Resources\ProductReviewResource;

class ReviewController extends APIController
{
    /**
     * Create a controller instance.
     *
     * @return void
     */
    public function __construct(
        protected ProductRepository $productRepository,
        protected ProductReviewRepository $productReviewRepository,
        protected ProductReviewAttachmentRepository $productReviewAttachmentRepository
    ) {}

    /**
     * Pending review status.
     */
    const STATUS_PENDING = 'pending';

    /**
     * Approved review status.
     */
    const STATUS_APPROVED = 'approved';

    /**
     * Product listings.
     */
    public function index(int $id): JsonResource
    {
        $customerId = auth()->guard('customer')->id();

        $product = $this->productRepository
            ->findOrFail($id)
            ->reviews()
            ->where(function ($query) use ($customerId) {
                $query->where('status', self::STATUS_APPROVED);

                if ($customerId) {
                    $query->orWhere(function ($subQuery) use ($customerId) {
                        $subQuery->where('customer_id', $customerId)
                            ->where('status', self::STATUS_PENDING);
                    });
                }
            })
            ->orderByDesc('id')
            ->paginate(8);

        if (core()->getConfigData('catalog.products.review.censoring_reviewer_name')) {
            $product->getCollection()->transform(function ($review) {
                $review->name = $this->censorReviewerName($review->name);

                return $review;
            });
        }

        return ProductReviewResource::collection($product);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(int $id): JsonResource
    {
        $allowCustomerReview = (bool) core()->getConfigData('catalog.products.review.customer_review');

        $allowGuestReview = (bool) core()->getConfigData('catalog.products.review.guest_review');

        $customerId = auth()->guard('customer')->id();

        if (! $allowCustomerReview) {
            return new JsonResource([
                'message' => trans('shop::app.products.view.reviews.review-disabled'),
            ]);
        }

        if (! $customerId && ! $allowGuestReview) {
            return new JsonResource([
                'message' => trans('shop::app.products.view.reviews.login-required'),
            ]);
        }

        $this->validate(request(), [
            'title' => 'required',
            'comment' => 'required',
            'rating' => 'required|numeric|min:1|max:5',
            'name' => $customerId ? 'nullable' : 'required|string',
            'attachments' => 'array',
            'attachments.*' => 'file|mimetypes:image/*,video/*',
        ]);

        $data = array_merge(request()->only([
            'title',
            'comment',
            'rating',
        ]), [
            'attachments' => request()->file('attachments') ?? [],
            'status' => $customerId ? self::STATUS_APPROVED : self::STATUS_PENDING,
            'product_id' => $id,
        ]);

        $data['name'] = auth()->guard('customer')->user()?->name ?? request()->input('name');
        $data['customer_id'] = $customerId;

        Event::dispatch('customer.review.create.before', $id);

        $review = $this->productReviewRepository->create($data);

        $this->productReviewAttachmentRepository->upload($data['attachments'], $review);

        Event::dispatch('customer.review.create.after', $review);

        return new JsonResource([
            'message' => trans('shop::app.products.view.reviews.success'),
        ]);
    }

    /**
     * Translate the specified resource in storage.
     */
    public function translate(int $productId, int $reviewId): JsonResponse
    {
        $review = $this->productReviewRepository->find($reviewId);

        if ($review?->status !== self::STATUS_APPROVED) {
            return new JsonResponse([
                'message' => trans('shop::app.products.view.reviews.empty-review'),
            ], 400);
        }

        $currentLocale = core()->getCurrentLocale();

        $prompt = "
        Translate the following product review to $currentLocale->name. Ensure that the translation retains the sentiment and conveys the meaning accurately. If specific product-related terms or expressions are commonly used in the $currentLocale->name, please adapt accordingly.
        ---

        **Original Product Review:**
        $review->comment

        ---
        Translation:
        ";

        try {
            $model = core()->getConfigData('general.magic_ai.review_translation.model');

            $response = MagicAI::setModel($model)
                ->setPrompt($prompt)
                ->ask();

            return new JsonResponse([
                'content' => $response,
            ]);
        } catch (\Exception $e) {
            return new JsonResponse([
                'message' => trans('shop::app.errors.500.title'),
            ], 500);
        }
    }

    /**
     * Censoring the reviewer name.
     */
    private function censorReviewerName(string $name): string
    {
        return collect(explode(' ', $name))
            ->map(fn ($part) => mb_substr($part, 0, 1).str_repeat('*', max(mb_strlen($part) - 1, 0)))
            ->join(' ');
    }
}
