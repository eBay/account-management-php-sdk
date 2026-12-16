# ChangeLog

## 0.5.0 (12/16/2026)

### Breaking changes

- `BuyerBiddingSummary::$bidsWithSellerPercentage` (from `itemBiddingActivity`) is now `?int` instead of `?string`. The API returns a whole number, such as `20`.

## 0.4.0 (12/15/2026)

### Breaking changes

- Removed the `user` operation from `EBayGraphClient`. It moved to the Other APIs SDK as `OtherApisClient->graphQL->user()`.
- `itemBiddingActivity()` takes each bid history pagination variable as its own parameter: `$activeBidHistoryRecordsPaginationInput`, `$cancelledBidHistoryRecordsPaginationInput` and `$retractedBidHistoryRecordsPaginationInput`. They are no longer properties of `ItemBiddingActivityInput`, and `ItemBiddingActivityInput::toVariables()` is removed.
- GraphQL input classes' `fromArray()` no longer unwraps data nested under an `input` key. Pass the input object's fields directly.

- The following operations were removed from `EBayGraphClient`:
  - `user`
- The following operations changed signature on `EBayGraphClient`:
| Operation | Previous signature | New signature |
| --- | --- | --- |
| `itemBiddingActivity` | `itemBiddingActivity(ItemBiddingActivityInput input, ?string accessToken, ?RequestOptions requestOptions)` | `itemBiddingActivity(ItemBiddingActivityInput input, ?\EBay\AccountManagement\GraphQL\Types\ItemBiddingActivity\Input\PageInfoInput activeBidHistoryRecordsPaginationInput, ?\EBay\AccountManagement\GraphQL\Types\ItemBiddingActivity\Input\PageInfoInput cancelledBidHistoryRecordsPaginationInput, ?\EBay\AccountManagement\GraphQL\Types\ItemBiddingActivity\Input\PageInfoInput retractedBidHistoryRecordsPaginationInput, ?string accessToken, ?RequestOptions requestOptions)` |

### Fixed

- GraphQL fields typed as an interface now decode as the concrete class named by `__typename`. `BidRecord::$bidMetadata` is an `ActiveBidMetadata`, `CancelledBidMetadata` or `RetractedBidMetadata` instead of always the base `BidMetadata`. Data without `__typename`, or with a type the SDK does not know, still decodes as the base class.

## 0.3.1 (12/11/2026)

### Security

- Upgraded `guzzlehttp/guzzle` to `^7.16.5` to fix [CVE-2026-145603](https://www.cve.org/CVERecord?id=CVE-2026-145603), where Guzzle's cURL handlers could silently skip a malformed proxy URL and send requests directly.

## 0.3.0 (11/26/2026)

### Security

- `KiotaAuthProvider` created with an empty `$allowedHosts` list no longer returns the access token for every host. It now requires the URL's host to be in the list.

### Added

- Local mock servers: a base URL may use plain `http` when its host is a loopback host (`127.0.0.1`, `::1` or `localhost`) that you also pass in `$allowedHosts`, for example `allowedHosts: ['127.0.0.1']`. Every other host still requires `https`. `AccountManagementConfiguration::LOOPBACK_HOSTS` lists the loopback hosts.
- `AccountManagementConfiguration::untrustedReason()` says why a URL may not receive the access token, and `AccountManagementConfiguration::normalizeHost()` normalizes a host the same way the SDK compares hosts.

### Changed

- Updated the `account-v1` OpenAPI document to the latest definitions.
- Updated the GraphQL schema to the latest definitions.
- Hosts are compared lowercased and without IPv6 brackets, so `[::1]` and `::1` match.
- A rejected base URL now says whether the scheme or the host is not trusted.

## 0.2.0 (09/14/2026)

### Breaking changes

#### Renamed clients and members

| Surface | Previous | Current |
| --- | --- | --- |
| REST client | `SellAccountV1Client` | `AccountV1Client` |
| REST client | `SellAccountV2Client` | `AccountV2Client` |
| REST client | `SellFinancesV1Client` | `FinancesClient` |
| `AccountManagementClient` member | `$sellAccountV1` | `$accountV1` |
| `AccountManagementClient` member | `$sellAccountV2` | `$accountV2` |
| `AccountManagementClient` member | `$sellFinances` | `$finances` |

#### Changed signatures

`AccountV2Client`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `setUserPreferences` | `(mixed $body, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` | `(SetUserPreferencesRequest $body, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |

`FinancesClient`:

| Operation | Previous parameters | Current parameters |
| --- | --- | --- |
| `getOrderEarnings` | `(?string $filter, ?string $limit, ?string $offset, ?string $sort, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?array $filter, ?int $limit, ?int $offset, ?array $sort, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getOrderEarningsSummary` | `(?string $filter, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?array $filter, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getPayouts` | `(?string $filter, ?string $limit, ?string $offset, ?string $sort, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?array $filter, ?int $limit, ?int $offset, ?array $sort, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getPayoutSummary` | `(?string $filter, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?array $filter, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getTransactions` | `(?string $filter, ?string $limit, ?string $offset, ?string $sort, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?array $filter, ?int $limit, ?int $offset, ?array $sort, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |
| `getTransactionSummary` | `(?string $filter, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` | `(?array $filter, ?string $xEBAYCMARKETPLACEID, ?string $accessToken, ?RequestOptions $requestOptions)` |
