# BlackCat Integrity & Compliance Evidence

Repo zaměřené na integritu dat, důkazní materiál (audit trails, hashes, notarization). Integruje `blackcat-crypto`, `blackcat-governance`, `blackcat-security`.

## Stage 1 – Foundation ✅

- **Konfigurace** – `config/example.integrity.php` definuje cestu k ledgeru, telemetrii, podepisovacím klíčům a volitelným napojením na crypto/messaging. Podporuje `${env:}` / `${file:}` placeholders + autogeneruje ed25519 klíče ve složce `var/keys`.
- **Runtime / CLI** – `bin/integrity <config> record|list`, `bin/sign <config>`, `bin/verify <config>` sdílí společný bootstrap a volitelně šifrují evidence přes `blackcat-crypto` + publikují eventy do `blackcat-messaging`.
- **Telemetry & Evidence Ledger** – `var/ledger.ndjson` ukládá záznamy se SHA-512 hash a zároveň zvyšuje Prometheus counter `integrity_records_total`.
- **Signing** – `SigningKeyStore` se stará o rotaci/uložení klíčů a CLI `sign/verify` je používá spolu s libsodium.
- **Testing** – `tests/SmokeTest.php` ověřuje record/sign/verify flow.

```bash
export BLACKCAT_INTEGRITY_CONFIG=blackcat-integrity/config/example.integrity.php

php bin/integrity $BLACKCAT_INTEGRITY_CONFIG record payout.signature '{"ledger":"blackcat-payout","hash":"..."}'
php bin/integrity $BLACKCAT_INTEGRITY_CONFIG list
php bin/integrity $BLACKCAT_INTEGRITY_CONFIG ledger:tail 5
php bin/integrity $BLACKCAT_INTEGRITY_CONFIG ledger:export payout var/payout-export.json
php bin/sign $BLACKCAT_INTEGRITY_CONFIG payout.signature '{"ledger":"blackcat-payout"}' > signed.json
php bin/verify $BLACKCAT_INTEGRITY_CONFIG signed.json
```

Ledger (`var/ledger.ndjson`) ukládá události s SHA-512 hash. Evidence lze volitelně zapečetit (`sealed`) pomocí `blackcat-crypto`. Další pipeline (např. `blackcat-compliance`) může tento soubor uploadovat do bezpečného úložiště/HSM.

## Stage 2 – Storage & Governance ✅

- **StorageBridge** – evidence se při každém zápisu ukládají i do `blackcat-storage` (`integrity/evidence/<ID>.json`). CLI příkaz `ledger:tail [limit]` rychle zobrazí poslední záznamy.
- **GovernanceBridge** – pokouší se napojit na `blackcat-governance` (pokud jsou dostupné dependency) a zapisuje audit eventy; pokud není k dispozici, ukládá fallback NDJSON.
- **Config** – nové sekce `storage` a `governance` v `config/example.integrity.php` + společný bootstrap, aby integrace fungovala i v CLI `bin/integrity`.

## Stage 3 – Marketplace & Compliance ✅

- **PayoutBridge** – evidence s metadaty `component_id` automaticky zapisují payout entries (využívá `blackcat-marketplace` manifests + `blackcat-payout` ledger). CLI `ledger:export payout out.json` generuje export pro payout služby.
- **ComplianceBridge** – při každé evidenci se vytvoří audit event v `blackcat-compliance` (nebo fallback NDJSON).
- **CLI** – `ledger:export <format> <output>` umožňuje export dat pro payout/compliance; `ledger:tail` stále dostupný.
