# Stamp commissioning

- Save the artwork-only picker thumbnail at `designs/<id>/<revision>/preview.png`. Cockpit loads this path directly. Register that same path under `thumbnails` and its checksum under `files` in `collection.json`. Keep full stamp proofs separate. Thumbnails must omit sample and actual QR codes, identifiers, and transaction fields.
- Keep the six required Pay Code slots in each new design: brand, amount, recipient, purpose, expiry, and instructions. The shared renderer adds the identifier, Sample caption, and QR to the full preview.
- Before publishing, inspect the thumbnail and full proof separately. Check the catalog paths and checksums, run the collection tests, and confirm the full preview renders the required fields and QR.
- After deployment, confirm the artwork-only thumbnail in Cockpit’s Design tab and the dynamic QR in its full Stamp preview.
