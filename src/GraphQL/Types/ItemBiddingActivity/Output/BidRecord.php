<?php

// Copyright 2026 eBay Inc.
//
// Licensed under the Apache License, Version 2.0 (the "License");
// you may not use this file except in compliance with the License.
// You may obtain a copy of the License at
//
//     http://www.apache.org/licenses/LICENSE-2.0
//
// Unless required by applicable law or agreed to in writing, software
// distributed under the License is distributed on an "AS IS" BASIS,
// WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
// See the License for the specific language governing permissions and
// limitations under the License.

declare(strict_types=1);

namespace EBay\AccountManagement\GraphQL\Types\ItemBiddingActivity\Output;

readonly class BidRecord
{
    public function __construct(
        public ?ConvertedAmount $bidAmount = null,
        public ?User $bidder = null,
        public ?BuyerBiddingSummary $buyerBiddingSummary = null,
        public BidMetadata|ActiveBidMetadata|CancelledBidMetadata|RetractedBidMetadata|null $bidMetadata = null,
    ) {}

    /** @param array<string, mixed> $data */
    public static function fromArray(array $data): self
    {
        return new self(
            bidAmount: isset($data['bidAmount']) ? ConvertedAmount::fromArray($data['bidAmount']) : null,
            bidder: isset($data['bidder']) ? User::fromArray($data['bidder']) : null,
            buyerBiddingSummary: isset($data['buyerBiddingSummary']) ? BuyerBiddingSummary::fromArray($data['buyerBiddingSummary']) : null,
            bidMetadata: isset($data['bidMetadata']) ? BidMetadata::fromArray($data['bidMetadata']) : null,
        );
    }
}
