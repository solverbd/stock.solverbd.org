# API & Domain Notes

See the API overview table in `README-JAVA.md` §6. This file records the exact request/response details that are easy to get wrong.

## Error contract
```json
{
  "timestamp": "2026-12-19T05:49:49.345Z",
  "status": 400,
  "code": "VALIDATION_FAILED",
  "message": "Validation failed. Please check the highlighted fields.",
  "fieldErrors": [{"field": "items", "message": "At least one line item is required"}],
  "path": "/api/bills"
}
```
Domain codes used in services:
| Code | HTTP | Meaning |
|---|---|---|
| `VALIDATION_FAILED` | 400 | Bean validation or service-level input rule |
| `BUSINESS_RULE_VIOLATION` | 400 | Domain rule (over-allocation, cross-party, etc.) |
| `INSUFFICIENT_STOCK` | 400 | Sale lines exceed product stock |
| `BILL_LOCKED` / `RECEIPT_LOCKED` | 400 | Document locked; requires `bills.unlock` |
| `NOT_FOUND` | 404 | Entity missing |
| `ACCESS_DENIED` | 403 | Missing permission |
| `FILE_TOO_LARGE` | 413 | Upload exceeds limits (work order 10 MB, image 2 MB) |

## Bill create/update (multipart)
`POST /api/bills` and `PUT /api/bills/{id}` are `multipart/form-data`:
- `data` — JSON (Content-Type `application/json`):
```json
{
  "partyId": 1,
  "billDate": "2026-12-19",
  "billType": "GENERAL",
  "quotationId": null,
  "workOrderId": null,
  "workOrderTitle": "Repair of loom parts",
  "workOrderDescription": "Replace worn bolts",
  "vatType": "VAT_AIT",
  "vatPercent": 5,
  "aitPercent": 1,
  "authorizedById": null,
  "notes": "…",
  "items": [
    {"productId": 1, "description": "Steel Bolt 12mm", "unit": "PCS", "quantity": 20, "unitPrice": 65, "discount": 100},
    {"productId": null, "description": "Labour charge", "unit": "JOB", "quantity": 1, "unitPrice": 1500, "discount": 0}
  ]
}
```
- `file` — optional work-order file (PDF/PNG/JPG/DOC/DOCX/XLS/XLSX, ≤10 MB). If provided and `workOrderId` is absent, a work order is created automatically and linked to the bill.
- On create: a delivery challan is generated automatically with the same items; product stock is deducted (`SALE` movements); the linked work order is marked `COMPLETED` if it was `OPEN`.
- On update: previous stock deductions are restored then re-applied against the new lines; the existing challan's items are replaced. Locked bills are rejected with `BILL_LOCKED`.

## Money receipt
```json
{
  "partyId": 1,
  "receiptDate": "2026-12-19",
  "amount": 1500,
  "paymentMethod": "BANK",
  "referenceNo": "TRX-778",
  "notes": "Partial payment",
  "authorizedById": null,
  "allocations": [{"billId": 2, "amount": 1000}]
}
```
Validation: each allocation > 0; bill must belong to the same party, be active, not fully paid, and allocation ≤ current due; total allocations ≤ receipt amount. Unallocated amount is allowed (advance).

## Reports query parameters
| Endpoint | Params |
|---|---|
| `/api/reports/sales` | `from`, `to`, `partyId` |
| `/api/reports/vat` | `from`, `to`, `vatStatus` (`0` pending / `1` settled) |
| `/api/reports/pending` | `partyId`, `asOf` |
| `/api/reports/party-ledger/{partyId}` | `from`, `to` |
| `/api/reports/stock` | — |
| `/api/reports/profit` | `from`, `to` |

Defaults: `from` = first day of current month, `to` = today.

## Number prefixes
`BILL`, `WO`, `CHN` (challan), `QTN` (quotation), `MR` (money receipt), `SR` (sales return), `PCL` (parcel), `PRTN` (parcel return), `ADJ` (stock adjustment). Format `PREFIX-YYYY-NNNN`, sequence resets per year in table `number_sequences(prefix_key, series_year, last_number)`.
