<?php

namespace App\Services;

use App\Models\Conversation;
use App\Models\CustomerOrder;
use App\Models\GapoktanMember;
use App\Models\Product;
use App\Models\User;

class ChatEligibilityService
{
    /**
     * Determine whether two users are allowed to chat, and under what context.
     *
     * Allowed pairs:
     * - petani & petani who are members of the same gapoktan
     * - petani & customer who are linked through a customer order
     * - petani & customer, where the petani has a published product (pre-purchase inquiry)
     *
     * @return array{type: string, id: int}|null
     */
    public function eligibleContext(User $a, User $b): ?array
    {
        $gapoktanId = $this->sharedGapoktanId($a, $b);

        if ($gapoktanId) {
            return ['type' => Conversation::CONTEXT_GAPOKTAN, 'id' => $gapoktanId];
        }

        $orderId = $this->sharedOrderId($a, $b);

        if ($orderId) {
            return ['type' => Conversation::CONTEXT_ORDER, 'id' => $orderId];
        }

        $productId = $this->inquirableProductId($a, $b);

        if ($productId) {
            return ['type' => Conversation::CONTEXT_PRODUCT, 'id' => $productId];
        }

        return null;
    }

    public function canChat(User $a, User $b): bool
    {
        return $this->eligibleContext($a, $b) !== null;
    }

    private function sharedGapoktanId(User $a, User $b): ?int
    {
        $aGapoktanIds = GapoktanMember::query()
            ->where('user_id', $a->id)
            ->pluck('gapoktan_id');

        if ($aGapoktanIds->isEmpty()) {
            return null;
        }

        $shared = GapoktanMember::query()
            ->where('user_id', $b->id)
            ->whereIn('gapoktan_id', $aGapoktanIds)
            ->value('gapoktan_id');

        return $shared;
    }

    private function sharedOrderId(User $a, User $b): ?int
    {
        return CustomerOrder::query()
            ->where(function ($query) use ($a, $b) {
                $query->where('customer_id', $a->id)->where('seller_id', $b->id);
            })
            ->orWhere(function ($query) use ($a, $b) {
                $query->where('customer_id', $b->id)->where('seller_id', $a->id);
            })
            ->value('id');
    }

    /**
     * A customer may chat with any petani who has at least one published
     * product, so they can ask about it before placing an order.
     */
    private function inquirableProductId(User $a, User $b): ?int
    {
        [$customer, $petani] = $a->isCustomer() ? [$a, $b] : [$b, $a];

        if (! $customer->isCustomer() || ! $petani->isPetani()) {
            return null;
        }

        return Product::query()
            ->where('user_id', $petani->id)
            ->where('status', Product::STATUS_PUBLISHED)
            ->value('id');
    }
}
