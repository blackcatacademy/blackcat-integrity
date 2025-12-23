# BlackCat Integrity & Compliance Evidence

Integrity, evidence, and notarization primitives for the BlackCat ecosystem.
Integrates with optional modules like `blackcat-crypto`, `blackcat-governance`, and `blackcat-security`.

## Stage 1 – Foundation ✅

- **Config** – `config/example.integrity.php` defines ledger path, telemetry, signing keys, and optional bridges. Supports `${env:}` / `${file:}` placeholders and auto-generates Ed25519 keys under `var/keys`.
- **CLI** – `bin/integrity <config> record|list`, `bin/sign <config>`, `bin/verify <config>` share a common bootstrap. Evidence can be sealed via `blackcat-crypto` and emitted to `blackcat-messaging` when available.
- **Telemetry & evidence ledger** – `var/ledger.ndjson` stores entries with a SHA-512 hash and increments the Prometheus counter `integrity_records_total`.
- **Signing** – `SigningKeyStore` manages keys; `bin/sign`/`bin/verify` uses libsodium.
- **Testing** – `tests/SmokeTest.php` validates the record/sign/verify flow.

```bash
php bin/integrity config/example.integrity.php record payout.signature '{"ledger":"blackcat-payout","hash":"..."}'
php bin/integrity config/example.integrity.php list
php bin/integrity config/example.integrity.php ledger:tail 5
php bin/integrity config/example.integrity.php ledger:export payout var/payout-export.json
php bin/sign config/example.integrity.php payout.signature '{"ledger":"blackcat-payout"}' > signed.json
php bin/verify config/example.integrity.php signed.json
```

The ledger (`var/ledger.ndjson`) stores events with a SHA-512 hash. Evidence can optionally be sealed (`sealed`) via `blackcat-crypto`. Downstream pipelines (e.g. `blackcat-compliance`) can upload it to secure storage / HSM-backed systems.

## Stage 2 – Storage & Governance ✅

- **StorageBridge** – stores evidence into `blackcat-storage` on every append (`integrity/evidence/<ID>.json`).
- **GovernanceBridge** – emits audit events to `blackcat-governance` when present; otherwise uses a fallback NDJSON store.
- **Config** – `storage` and `governance` sections in `config/example.integrity.php` + shared bootstrap.

## Stage 3 – Marketplace & Compliance ✅

- **PayoutBridge** – evidence with `component_id` metadata can be exported for payout services (`ledger:export payout out.json`).
- **ComplianceBridge** – creates an audit event in `blackcat-compliance` (or fallback NDJSON) for every record.
- **CLI** – `ledger:export <format> <output>` supports exports for payout/compliance; `ledger:tail` remains available.
