# Integrity – Roadmap
- Stage 1 ✅: Hashing & notarization API (`EvidenceService`, CLI, SHA-512 ledger, config, telemetry, crypto/messaging bridges, signing keystore, smoke test)
- Stage 2 ✅: Evidence storage + governance integration (StorageBridge → `blackcat-storage`, GovernanceBridge → `blackcat-governance` w/ fallback, CLI `ledger:tail`, smoke test updates)
- Stage 3 ✅: Integration s marketplace payouts a compliance reporting (PayoutBridge, ComplianceBridge, CLI `ledger:export`)

## Stage 4 – Cross-Ecosystem Automation
- Wire blackcat-integrity services into installer/orchestrator pipelines for push-button deployments.
- Expand contract tests covering dependencies listed in ECOSYSTEM.md.
- Publish metrics/controls so observability, security, and governance repos can reason about blackcat-integrity automatically.

## Stage 5 – Continuous AI Augmentation
- Ship AI-ready manifests/tutorials enabling GPT installers to compose blackcat-integrity stacks autonomously.
- Add self-healing + policy feedback loops leveraging blackcat-agent, blackcat-governance, and marketplace signals.
- Feed anonymized adoption data to blackcat-usage and reward contributors via blackcat-payout.
