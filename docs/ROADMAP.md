# Integrity – Roadmap
- Stage 1 ✅: Hashing & notarization API (`EvidenceService`, CLI, SHA-512 ledger, config, telemetry, crypto/messaging bridges, signing keystore, smoke test)
- Stage 2 ✅: Evidence storage + governance integration (StorageBridge → `blackcat-storage`, GovernanceBridge → `blackcat-governance` w/ fallback, CLI `ledger:tail`, smoke test updates)
- Stage 3 ✅: Marketplace payouts + compliance reporting integrations (PayoutBridge, ComplianceBridge, CLI `ledger:export`)

## Stage 3.5 — Web3 anchoring bridge (in progress)
- ✅ Canonical Merkle/tree roots for “what is installed / what is released” (`src/TrustKernel/Sha256Merkle.php`).
- ✅ Canonical trust policy hash (v1) for on-chain `policyHash` (`src/TrustKernel/TrustPolicyV1.php`).
- ✅ Canonical JSON hashing helper (`src/TrustKernel/CanonicalJson.php`).
- ✅ Baseline `root+uri` receipt format (`src/TrustKernel/RootUriReceiptV1.php`) + URI hashing (`src/TrustKernel/UriHasher.php`).
- Define ABI-friendly payload encodings for:
  - `root+uri` mode (cheap baseline),
  - `full detail` mode (paranoid; chunked or referenced).
- Provide a verifier-friendly “receipt” format (hashing rules + versioning) shared across:
  - `blackcat-kernel-contracts` (on-chain registry/controller),
  - `blackcat-core` (runtime enforcement),
  - `blackcat-cli` / `blackcat-installer` (operators/bootstrapping).

## Stage 4 – Cross-Ecosystem Automation
- Wire blackcat-integrity services into installer/orchestrator pipelines for push-button deployments.
- Expand contract tests covering dependencies listed in ECOSYSTEM.md.
- Publish metrics/controls so observability, security, and governance repos can reason about blackcat-integrity automatically.

## Stage 5 – Continuous AI Augmentation
- Ship AI-ready manifests/tutorials enabling GPT installers to compose blackcat-integrity stacks autonomously.
- Add self-healing + policy feedback loops leveraging blackcat-agent, blackcat-governance, and marketplace signals.
- Feed anonymized adoption data to blackcat-usage and reward contributors via blackcat-payout.
