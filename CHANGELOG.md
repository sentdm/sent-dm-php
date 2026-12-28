# Changelog

## [0.53.0](https://github.com/sentdm/sent-dm-php/compare/v0.52.0...v0.53.0) (2026-12-28)


### ⚠ BREAKING CHANGES

* **api:** templates take and return STL documents and list their versions

### Features

* **api:** sync OpenAPI spec from production ([1b6c1bd](https://github.com/sentdm/sent-dm-php/commit/1b6c1bdb16adba47a540b550732c026b875c6c4d))
* **api:** templates take and return STL documents and list their versions ([6f0459c](https://github.com/sentdm/sent-dm-php/commit/6f0459cb73ecedf2a7d0c5f4a98a0347d8880bf3))

## [0.52.0](https://github.com/sentdm/sent-dm-php/compare/v0.51.0...v0.52.0) (2026-12-25)


### Features

* **api:** messages return scheduled_at and take agent_id, and numbers return sender_id ([d5561a8](https://github.com/sentdm/sent-dm-php/commit/d5561a861d531dc6269b4c9c64fdc79cc5faa0d7))

## [0.51.0](https://github.com/sentdm/sent-dm-php/compare/v0.50.0...v0.51.0) (2026-12-11)


### Features

* **api:** sync OpenAPI spec from production ([921c46f](https://github.com/sentdm/sent-dm-php/commit/921c46fd2bfebe9148dcc87f9deca1b4b3726e96))
* **api:** sync OpenAPI spec from production ([1558bc3](https://github.com/sentdm/sent-dm-php/commit/1558bc3622c61d653cb820be6b4d998178ee165c))
* **webhooks:** version 1 webhooks are retired; webhook_version is deprecated and ignored, and sender_profile is no longer returned ([91a57a3](https://github.com/sentdm/sent-dm-php/commit/91a57a39f5cb87f9e0cbfc2b0aa52c41a0033316))

## [0.50.0](https://github.com/sentdm/sent-dm-php/compare/v0.49.0...v0.50.0) (2026-11-24)


### ⚠ BREAKING CHANGES

* **api:** markets move to channels.markets and 10DLC numbers to markets.add_numbers

### Features

* **api:** markets move to channels.markets and 10DLC numbers to markets.add_numbers ([543e8fc](https://github.com/sentdm/sent-dm-php/commit/543e8fc9dcd6f2c55c0f432e1323dd730723e5c1))

## [0.49.0](https://github.com/sentdm/sent-dm-php/compare/v0.48.0...v0.49.0) (2026-11-12)


### Features

* **api:** methods for the US 10DLC campaigns, numbers and market compliance ([c08a176](https://github.com/sentdm/sent-dm-php/commit/c08a17694b6acff9a26a49fe7cdc4bd6046055a8))

## [0.48.0](https://github.com/sentdm/sent-dm-php/compare/v0.47.0...v0.48.0) (2026-11-12)


### ⚠ BREAKING CHANGES

* **api:** sync OpenAPI spec from production

### Features

* **api:** sync OpenAPI spec from production ([ef7cf83](https://github.com/sentdm/sent-dm-php/commit/ef7cf83216716568e71201c0e5b7753ab7c755f7))

## [0.47.0](https://github.com/sentdm/sent-dm-php/compare/v0.46.0...v0.47.0) (2026-11-06)


### ⚠ BREAKING CHANGES

* **api:** stable names for shared models; typed methods for sender profiles, channels, compliance requirements and message cancel

### Features

* **api:** stable names for shared models; typed methods for sender profiles, channels, compliance requirements and message cancel ([34339cc](https://github.com/sentdm/sent-dm-php/commit/34339ccbe0c3c34e9a35c34f1f91a3b99f95fabd))

## [0.46.0](https://github.com/sentdm/sent-dm-php/compare/v0.45.0...v0.46.0) (2026-11-05)


### Features

* **api:** sync OpenAPI spec from production ([3456a5e](https://github.com/sentdm/sent-dm-php/commit/3456a5e49b1adfbd8d186e7444704816ddccfb4d))

## [0.45.0](https://github.com/sentdm/sent-dm-php/compare/v0.44.1...v0.45.0) (2026-11-04)


### Features

* **pagination:** expose page, page_size, total_count and total_pages on every page model ([1706a10](https://github.com/sentdm/sent-dm-php/commit/1706a100b4853a42bbd55b36a51058774a13b9e2))

## [0.44.1](https://github.com/sentdm/sent-dm-php/compare/v0.44.0...v0.44.1) (2026-11-03)


### Bug Fixes

* **pagination:** hydrate has_more and advance the page on getNextPage() ([bd08036](https://github.com/sentdm/sent-dm-php/commit/bd08036fa55eb5a7c6f8163ab9d4cec297880817))
* **pagination:** hydrate has_more and advance the page on getNextPage() ([6e4b8f9](https://github.com/sentdm/sent-dm-php/commit/6e4b8f9962a52ac2babbb69836fe12003be5118f))

## [0.44.0](https://github.com/sentdm/sent-dm-php/compare/v0.43.2...v0.44.0) (2026-11-03)


### Features

* **api:** add messages.resend to resend a message on its id ([87bda84](https://github.com/sentdm/sent-dm-php/commit/87bda8406e5193576cdf4c8f030285cf6aba484a))

## [0.43.2](https://github.com/sentdm/sent-dm-php/compare/v0.43.1...v0.43.2) (2026-11-03)


### Bug Fixes

* **api:** let channels.voice update() send an explicit null agent_id ([17d91b7](https://github.com/sentdm/sent-dm-php/commit/17d91b727cb1211e1aa6645cb998df03d6f8dc4d))
* **api:** let channels.voice update() send an explicit null agent_id ([d932798](https://github.com/sentdm/sent-dm-php/commit/d9327985496081daf19b7a7a7542927a69bdcd30))
* **client:** drop content-type header on bodyless delete requests ([89036c8](https://github.com/sentdm/sent-dm-php/commit/89036c88d9753025d009963d09b81e76ec375b97))
* **client:** drop content-type on any bodyless request, not just delete ([502398c](https://github.com/sentdm/sent-dm-php/commit/502398c9873bce3721b6e89eb256bf52f61e35ed))
* **client:** drop content-type on any bodyless request, not just delete ([f6daf50](https://github.com/sentdm/sent-dm-php/commit/f6daf50879b96c48036873dca3fde61f0401aeef))

## [0.43.1](https://github.com/sentdm/sent-dm-php/compare/v0.43.0...v0.43.1) (2026-10-30)


### Documentation

* **api:** describe the default body type on template bodies ([6a67292](https://github.com/sentdm/sent-dm-php/commit/6a67292922af2f9505933ab924357796149e531c))

## [0.43.0](https://github.com/sentdm/sent-dm-php/compare/v0.42.0...v0.43.0) (2026-10-30)


### Features

* **api:** sync generated SDKs from the committed spec ([2b4e1d4](https://github.com/sentdm/sent-dm-php/commit/2b4e1d4d3452be824ce8f8362a6a5c67ddd2fd01))

## [0.42.0](https://github.com/sentdm/sent-dm-php/compare/v0.41.0...v0.42.0) (2026-10-29)


### Features

* **api:** sync generated SDKs from the committed spec ([20cf8b3](https://github.com/sentdm/sent-dm-php/commit/20cf8b3d63522d5e6d5ea94370e9981923c3a4ef))
* **api:** sync generated SDKs from the committed spec ([4b21822](https://github.com/sentdm/sent-dm-php/commit/4b218224d839df8d17adb5ea6d62a8e2febec5b8))


### Chores

* **repo:** add the contributor contract and review rubric ([223a592](https://github.com/sentdm/sent-dm-php/commit/223a592aac8f5136028c3b0bd458ff11942a0a17))
* **repo:** add the contributor contract and the review workflow ([1c5e7ca](https://github.com/sentdm/sent-dm-php/commit/1c5e7ca3c9651e7ff93cb5acd70fa1f5c7985d4e))
* **repo:** rely on the managed Claude Code Review, drop the workflow ([2d86e42](https://github.com/sentdm/sent-dm-php/commit/2d86e4269e8d989df8746398336439e095deca47))
* **repo:** restore the contributor contract and review rubric ([3e2b58a](https://github.com/sentdm/sent-dm-php/commit/3e2b58a851219f371d4ed1c448c5a5f7b3756831))
* **repo:** restore the contributor contract and review rubric ([a4064d7](https://github.com/sentdm/sent-dm-php/commit/a4064d7d8110a24e7c939b808f582213796ed251))

## [0.41.0](https://github.com/sentdm/sent-dm-php/compare/v0.40.0...v0.41.0) (2026-10-28)


### Features

* **api:** add voice agents, the voice catalogue and agent_id ([2376192](https://github.com/sentdm/sent-dm-php/commit/2376192d6cd89a4d68b3b0f348742367521fa44d))
* **api:** sync generated SDKs from the committed spec ([93d19ba](https://github.com/sentdm/sent-dm-php/commit/93d19ba08743079360f8bb920eab8eac62d8516b))
* **api:** sync OpenAPI spec from production ([ec628f6](https://github.com/sentdm/sent-dm-php/commit/ec628f6c4b729a2fc44f3da8a1b87f5c5031663b))

## [0.40.0](https://github.com/sentdm/sent-dm-php/compare/v0.39.1...v0.40.0) (2026-10-23)


### ⚠ BREAKING CHANGES

* **api:** move calls and voice tokens under the voice resource

### Features

* **api:** move calls and voice tokens under the voice resource ([6fc97dc](https://github.com/sentdm/sent-dm-php/commit/6fc97dc2e03631fc8a630e02a0796640a6e8cc5f))
* **api:** sync generated SDKs from the committed spec ([9d28956](https://github.com/sentdm/sent-dm-php/commit/9d289564681f258c2d814ed8fdc8c793dc664e5a))

## [0.39.1](https://github.com/sentdm/sent-dm-php/compare/v0.39.0...v0.39.1) (2026-10-20)


### Chores

* **ci:** merge the seal-back PR directly when auto-merge is refused ([ceff8b9](https://github.com/sentdm/sent-dm-php/commit/ceff8b96de2b5101e906e2dbb3dca92cffb2c465))

## [0.39.0](https://github.com/sentdm/sent-dm-php/compare/v0.38.0...v0.39.0) (2026-10-20)


### Features

* **api:** sync generated SDKs from the committed spec ([6cc91d8](https://github.com/sentdm/sent-dm-php/commit/6cc91d82f0d3a82921573570e57b614dc2817355))
* **api:** sync OpenAPI spec from production ([ea29813](https://github.com/sentdm/sent-dm-php/commit/ea29813197ef3046da89fe1130e26fafb256535d))

## [0.38.0](https://github.com/sentdm/sent-dm-php/compare/v0.37.0...v0.38.0) (2026-10-09)


### Features

* **api:** sync generated SDKs from the committed spec ([1913058](https://github.com/sentdm/sent-dm-php/commit/19130588c2a5c8903e57904b4b4228caae353acd))
* **api:** sync OpenAPI spec from production ([8f330a0](https://github.com/sentdm/sent-dm-php/commit/8f330a08fe51cf632d48ce6005b1a74340c1f266))

## [0.37.0](https://github.com/sentdm/sent-dm-php/compare/v0.36.0...v0.37.0) (2026-10-06)


### Features

* **api:** sync generated SDKs from the committed spec ([0d689ed](https://github.com/sentdm/sent-dm-php/commit/0d689ed0d99c38532155093dd603bf40ee45e40a))
* **api:** sync OpenAPI spec from production ([dcb0135](https://github.com/sentdm/sent-dm-php/commit/dcb0135c86a522164741c5c01a157599405a9648))

## [0.36.0](https://github.com/sentdm/sent-dm-php/compare/v0.35.0...v0.36.0) (2026-10-01)


### Features

* **api:** add voice and calls endpoints to the SDKs ([379e2bd](https://github.com/sentdm/sent-dm-php/commit/379e2bdf02b18039e75c545edd46ca510d112538))
* **api:** sync generated SDKs from the committed spec ([4e0fd31](https://github.com/sentdm/sent-dm-php/commit/4e0fd3111e80c015aa76be7d66008fdb17263435))

## [0.35.0](https://github.com/sentdm/sent-dm-php/compare/v0.34.0...v0.35.0) (2026-09-30)


### Features

* **api:** sync OpenAPI spec from production ([b7b1e97](https://github.com/sentdm/sent-dm-php/commit/b7b1e976b367cab2f044b4d8be3592ef11fce730))

## [0.34.0](https://github.com/sentdm/sent-dm-php/compare/v0.33.0...v0.34.0) (2026-09-30)


### Features

* **api:** sync generated SDKs from the committed spec ([6789896](https://github.com/sentdm/sent-dm-php/commit/67898969e5c8a0871ec48b79f0468d225b94d09b))
* **api:** sync OpenAPI spec from production ([aae8228](https://github.com/sentdm/sent-dm-php/commit/aae822873b46f74739a77be8f5033aab391afecf))
* **api:** sync OpenAPI spec from production ([0eeda0b](https://github.com/sentdm/sent-dm-php/commit/0eeda0b20adb695a5a7d0e034401cb0f87fc7f3a))

## [0.33.0](https://github.com/sentdm/sent-dm-php/compare/v0.32.0...v0.33.0) (2026-09-18)


### Features

* **api:** sync OpenAPI spec from production ([d4e0e0a](https://github.com/sentdm/sent-dm-php/commit/d4e0e0a5d47a35f4d52284340871ffd82ba4da50))

## [0.32.0](https://github.com/sentdm/sent-dm-php/compare/v0.31.0...v0.32.0) (2026-09-10)


### Highlights

The contacts, templates, webhooks, webhook events, conversations, and conversation messages list methods now return a page you can iterate instead of a single response body. Iterate the result and the SDK fetches each page as it goes. This changes those methods' return type, so code that read the response body directly needs to iterate the page, or read its items, instead.

`page` and `page_size` are now optional on those calls. You don't have to pass them to list anything.

### Features

* **api:** configure page_number pagination for the v3 list endpoints ([947b7b2](https://github.com/sentdm/sent-dm-php/commit/947b7b29508bcb053cd9c1dae70177b2cb0c95ea))
* **api:** sync generated SDKs from the committed spec ([c493beb](https://github.com/sentdm/sent-dm-php/commit/c493beb28586aae7879485f3e1e12ef6d50a25de))

## [0.31.0](https://github.com/sentdm/sent-dm-php/compare/v0.30.0...v0.31.0) (2026-09-09)


### Highlights

This release is breaking for the webhook endpoints. Webhook responses now use one shared model instead of a separate type per operation: the create, retrieve, update and toggle-status response types are gone, and all four now return the shared webhook API response model (`ApiResponseWebhook`, in this language's casing). If your code references one of the removed types, or its nested data, error or meta members, point it at the shared model. The list, list-event-types, list-events, rotate-secret and test responses are unchanged, because each returns a different envelope.

### Features

* **api:** repoint dangling model refs at current v3 schema names ([093f8e2](https://github.com/sentdm/sent-dm-php/commit/093f8e2e02072c22dafefc04a0c59f4d82154f5e))

## [0.30.0](https://github.com/sentdm/sent-dm-php/compare/v0.29.0...v0.30.0) (2026-09-06)


### Features

* **api:** sync OpenAPI spec from production ([cfa43e9](https://github.com/sentdm/sent-dm-php/commit/cfa43e91f287317040a9d4598f3b1012da2e8921))
* **api:** sync OpenAPI spec from production ([59b1fe7](https://github.com/sentdm/sent-dm-php/commit/59b1fe7ea7ba343c42c3dabe898dec5de933ec4f))

## [0.29.0](https://github.com/sentdm/sent-dm-php/compare/v0.28.0...v0.29.0) (2026-08-31)


### Features

* **api:** sync OpenAPI spec from production ([8d446f8](https://github.com/sentdm/sent-dm-php/commit/8d446f80af19b342a0e50ca5a0646186a5d300b6))
* **api:** sync OpenAPI spec from production ([1e7fe7f](https://github.com/sentdm/sent-dm-php/commit/1e7fe7f80487582c2552403a44137c7459daf323))


### Bug Fixes

* sync the package version in src/Client.php to 0.28.0 ([d6d6dbd](https://github.com/sentdm/sent-dm-php/commit/d6d6dbdc1007f870e5e1ca414ceaec2bca42d8d0))

## [0.28.0](https://github.com/sentdm/sent-dm-php/compare/v0.27.0...v0.28.0) (2026-08-17)


### Highlights

Webhook payloads are now typed. The events Sent POSTs to your endpoint — `MessageEvent`, `InboundMessageEvent` and `TemplateEvent`, each with its own payload type — are generated types you can deserialize into, instead of a shape you had to hand-write from the docs.

The webhook delivery log is typed too. `event_data` on `GET /v3/webhooks/{id}/events` returns the exact envelope that was delivered, and now describes itself as one of those three rather than an opaque object.

Also in this release:

- `csp_id` on the brand object is deprecated and will be removed in a later release. It identifies the Campaign Service Provider that registered the brand, which is Sent, so the value is the same for every account. There is no replacement. Your own TCR identifiers, `tcr_brand_id` and `universal_ein`, are unaffected.
- Corrected descriptions for blocked sends, which now name the cases that gate a send before any delivery attempt: insufficient balance, a template not approved for sending, and free-form content with no open conversation.
- `campaign.volume` documents what an omitted value does. Leave it out and the campaign registers as standard, the higher-fee tier, with no error.

### Features

* **api:** sync OpenAPI spec from production ([a5bbe0b](https://github.com/sentdm/sent-dm-php/commit/a5bbe0b823db9194243c8f624ae0824feb59efb6))
* **api:** sync OpenAPI spec from production ([ab7b7ba](https://github.com/sentdm/sent-dm-php/commit/ab7b7baf3955595a243d5cb3959881ccae975372))
* **api:** sync OpenAPI spec from production ([86aa717](https://github.com/sentdm/sent-dm-php/commit/86aa717a917f0c4b2b8a30a21549a646d1ef8cb5))
* **sdk:** expose the delivered webhook payloads as models ([6345cab](https://github.com/sentdm/sent-dm-php/commit/6345cabc48e25ad27db8354eff01bbe8a13be63c))


### Chores

* add eager seal-dispatch workflow ([05db1cf](https://github.com/sentdm/sent-dm-php/commit/05db1cf3915b58a8b5fc5f8d93ecb90431167a3c))

## [0.27.0](https://github.com/sentdm/sent-dm-php/compare/v0.26.0...v0.27.0) (2026-08-08)


### Features

* **api:** sync OpenAPI spec from production ([2690356](https://github.com/sentdm/sent-dm-php/commit/2690356a9ef0b326dc7de10a94f7f295d9be02a5))


### Chores

* mark GitHub Releases as stable releases (prerelease: false) ([0c14853](https://github.com/sentdm/sent-dm-php/commit/0c148538acdb6e2b5b131dd4a0acc6963a3c1271))

## [0.26.0](https://github.com/sentdm/sent-dm-php/compare/v0.25.0...v0.26.0) (2026-07-07)


### Features

* enable release-please releases and back-sync trigger ([8113245](https://github.com/sentdm/sent-dm-php/commit/81132458b85b3929c54fb6dde1f8824a3f72a552))
* initial stlc build ([f7e4971](https://github.com/sentdm/sent-dm-php/commit/f7e497191a92300db703fa1c99c2c4ff81e71a7e))


### Chores

* add promote, back-sync, and trunk-lock workflows ([e22575a](https://github.com/sentdm/sent-dm-php/commit/e22575ac49007f2d8a3ddea2f1a46013f8c80d98))
* add release back-sync trigger workflow ([7ebd77c](https://github.com/sentdm/sent-dm-php/commit/7ebd77cc5f70a2f6bde8fdd05d68694a0ce48ae9))

## 0.25.0 (2026-07-02)

Full Changelog: [v0.24.0...v0.25.0](https://github.com/sentdm/sent-dm-php/compare/v0.24.0...v0.25.0)

### Features

* **api:** api update ([90808e6](https://github.com/sentdm/sent-dm-php/commit/90808e6f995430ffd000222afd154241ca0a967e))

## 0.24.0 (2026-06-30)

Full Changelog: [v0.23.0...v0.24.0](https://github.com/sentdm/sent-dm-php/compare/v0.23.0...v0.24.0)

### Features

* **api:** api update ([9b90725](https://github.com/sentdm/sent-dm-php/commit/9b907251a0683a94bb9d48a8c4e53dcb57e79399))
* **api:** api update ([b343626](https://github.com/sentdm/sent-dm-php/commit/b3436260c321335f3902a93ed9f8278e9a354423))

## 0.23.0 (2026-05-21)

Full Changelog: [v0.22.0...v0.23.0](https://github.com/sentdm/sent-dm-php/compare/v0.22.0...v0.23.0)

### Features

* **api:** api update ([3bebf6b](https://github.com/sentdm/sent-dm-php/commit/3bebf6bd3f6e07dbb691fe518fa39306a0fd2e78))
* **api:** api update ([dcb800d](https://github.com/sentdm/sent-dm-php/commit/dcb800de8105dcd760e06118cd905c177f658fbf))

## 0.22.0 (2026-05-14)

Full Changelog: [v0.21.0...v0.22.0](https://github.com/sentdm/sent-dm-php/compare/v0.21.0...v0.22.0)

### Features

* **api:** manual updates ([e7f9964](https://github.com/sentdm/sent-dm-php/commit/e7f9964b137a80c935d2b65250e96292109eecef))

## 0.21.0 (2026-05-14)

Full Changelog: [v0.20.2...v0.21.0](https://github.com/sentdm/sent-dm-php/compare/v0.20.2...v0.21.0)

### Features

* **api:** api update ([7f1cdc0](https://github.com/sentdm/sent-dm-php/commit/7f1cdc0d88f2c6b81252c138940a27f1d63c7ce6))

## 0.20.2 (2026-05-12)

Full Changelog: [v0.20.1...v0.20.2](https://github.com/sentdm/sent-dm-php/compare/v0.20.1...v0.20.2)

### Bug Fixes

* guzzle requires special handling to enable streaming ([3ba6140](https://github.com/sentdm/sent-dm-php/commit/3ba6140d55fd5db0768fcc09291e476a11f4a5b1))

## 0.20.1 (2026-04-29)

Full Changelog: [v0.20.0...v0.20.1](https://github.com/sentdm/sent-dm-php/compare/v0.20.0...v0.20.1)

## 0.20.0 (2026-04-29)

Full Changelog: [v0.19.0...v0.20.0](https://github.com/sentdm/sent-dm-php/compare/v0.19.0...v0.20.0)

### Features

* **api:** api update ([e903afc](https://github.com/sentdm/sent-dm-php/commit/e903afc858f78010070f9df4c616bb37bc300eb7))

## 0.19.0 (2026-04-29)

Full Changelog: [v0.18.0...v0.19.0](https://github.com/sentdm/sent-dm-php/compare/v0.18.0...v0.19.0)

### Features

* **api:** manual updates ([52241e4](https://github.com/sentdm/sent-dm-php/commit/52241e4f513da07c45b38ee811d0625954216a2a))

## 0.18.0 (2026-04-29)

Full Changelog: [v0.17.0...v0.18.0](https://github.com/sentdm/sent-dm-php/compare/v0.17.0...v0.18.0)

### Features

* support setting headers via env ([9ea33e1](https://github.com/sentdm/sent-dm-php/commit/9ea33e1b1c715502027712c71d5c8d15c26dd1c8))


### Bug Fixes

* revert enum parsing change that lead to unconditional failure ([ae15add](https://github.com/sentdm/sent-dm-php/commit/ae15addc2c6334d584b8acc0e94a138b87ec9648))

## 0.17.0 (2026-04-21)

Full Changelog: [v0.16.0...v0.17.0](https://github.com/sentdm/sent-dm-php/compare/v0.16.0...v0.17.0)

### Features

* **api:** api update ([60f33cb](https://github.com/sentdm/sent-dm-php/commit/60f33cb182159f04db0e5f57522e9bf2f2e95c98))

## 0.16.0 (2026-04-20)

Full Changelog: [v0.15.2...v0.16.0](https://github.com/sentdm/sent-dm-php/compare/v0.15.2...v0.16.0)

### Features

* **api:** api update ([e0b76bf](https://github.com/sentdm/sent-dm-php/commit/e0b76bf68faba34776470405778c6d6e9ab82dda))

## 0.15.2 (2026-04-20)

Full Changelog: [v0.15.1...v0.15.2](https://github.com/sentdm/sent-dm-php/compare/v0.15.1...v0.15.2)

### Bug Fixes

* **client:** resolve serialization issue with unions and enums ([7531884](https://github.com/sentdm/sent-dm-php/commit/75318844ced05775a1e0fd5f5864d0086f2ec480))
* populate enum-typed properties with enum instances ([033c91f](https://github.com/sentdm/sent-dm-php/commit/033c91f84a5673662f4bf0baad027e8fd86d32f6))

## 0.15.1 (2026-04-14)

Full Changelog: [v0.15.0...v0.15.1](https://github.com/sentdm/sent-dm-php/compare/v0.15.0...v0.15.1)

### Bug Fixes

* **client:** properly generate file params ([710aab9](https://github.com/sentdm/sent-dm-php/commit/710aab9f400a6782b26f3558e1daee112e1177b0))

## 0.15.0 (2026-04-07)

Full Changelog: [v0.14.0...v0.15.0](https://github.com/sentdm/sent-dm-php/compare/v0.14.0...v0.15.0)

### Features

* **api:** api update ([f13baaa](https://github.com/sentdm/sent-dm-php/commit/f13baaa1042a2380f3a8d57b3d59c29a53740424))

## 0.14.0 (2026-03-31)

Full Changelog: [v0.13.0...v0.14.0](https://github.com/sentdm/sent-dm-php/compare/v0.13.0...v0.14.0)

### Features

* **api:** manual updates ([db2cfed](https://github.com/sentdm/sent-dm-php/commit/db2cfed2d9237b20b5b4c346f017654ee1353080))

## 0.13.0 (2026-03-25)

Full Changelog: [v0.12.1...v0.13.0](https://github.com/sentdm/sent-dm-php/compare/v0.12.1...v0.13.0)

### Features

* **api:** api update ([cb94787](https://github.com/sentdm/sent-dm-php/commit/cb94787b9ae73bebf24b7e2a5b0e987d6dd36f48))
* **api:** api update ([2fd26c4](https://github.com/sentdm/sent-dm-php/commit/2fd26c4a48597b52d3cb2d90bbddffea0c7a3c01))

## 0.12.1 (2026-03-17)

Full Changelog: [v0.12.0...v0.12.1](https://github.com/sentdm/sent-dm-php/compare/v0.12.0...v0.12.1)

### Chores

* **internal:** tweak CI branches ([3b2b59b](https://github.com/sentdm/sent-dm-php/commit/3b2b59b809cd2e56f97960a32463ff60bb126666))

## 0.12.0 (2026-03-16)

Full Changelog: [v0.11.0...v0.12.0](https://github.com/sentdm/sent-dm-php/compare/v0.11.0...v0.12.0)

### Features

* **api:** api update ([0aace80](https://github.com/sentdm/sent-dm-php/commit/0aace809c1d086b7bfb119c576fc1d61436c8d09))

## 0.11.0 (2026-03-12)

Full Changelog: [v0.10.0...v0.11.0](https://github.com/sentdm/sent-dm-php/compare/v0.10.0...v0.11.0)

### Features

* **api:** manual updates ([2810a32](https://github.com/sentdm/sent-dm-php/commit/2810a3262f0ed0a83e6318e2d47c60524a66baaa))

## 0.10.0 (2026-03-12)

Full Changelog: [v0.9.0...v0.10.0](https://github.com/sentdm/sent-dm-php/compare/v0.9.0...v0.10.0)

### Features

* **api:** api update ([17068e4](https://github.com/sentdm/sent-dm-php/commit/17068e47e8cfdbca96116fe033041587d8215ee3))
* **api:** manual updates ([7766a76](https://github.com/sentdm/sent-dm-php/commit/7766a76f0539b56a806fcb2cd040399558bed4ee))
* **api:** manual updates ([c5d685d](https://github.com/sentdm/sent-dm-php/commit/c5d685dc51c6d9e147e05ff6e3b8694759875974))

## 0.9.0 (2026-03-11)

Full Changelog: [v0.8.0...v0.9.0](https://github.com/sentdm/sent-dm-php/compare/v0.8.0...v0.9.0)

### Features

* **api:** manual updates ([5b7e7f4](https://github.com/sentdm/sent-dm-php/commit/5b7e7f43256893878fb4e7e62a97693dd7bc131d))

## 0.8.0 (2026-03-11)

Full Changelog: [v0.7.0...v0.8.0](https://github.com/sentdm/sent-dm-php/compare/v0.7.0...v0.8.0)

### Features

* **api:** manual updates ([bbd3c51](https://github.com/sentdm/sent-dm-php/commit/bbd3c51ac80d1fba5be5a47eaf9585443b077999))

## 0.7.0 (2026-03-11)

Full Changelog: [v0.6.1...v0.7.0](https://github.com/sentdm/sent-dm-php/compare/v0.6.1...v0.7.0)

### Features

* **api:** api update ([f376b87](https://github.com/sentdm/sent-dm-php/commit/f376b87a15f19138b7026a65b974f08814362aac))

## 0.6.1 (2026-03-11)

Full Changelog: [v0.6.0...v0.6.1](https://github.com/sentdm/sent-dm-php/compare/v0.6.0...v0.6.1)

### Chores

* **internal:** codegen related update ([11c56a2](https://github.com/sentdm/sent-dm-php/commit/11c56a20603b0f7bd60da2e7d3762eec1f19a4c3))
* **internal:** upgrade phpunit ([516d9e8](https://github.com/sentdm/sent-dm-php/commit/516d9e8d332e45e6aad04cdecebffc39af6814ae))

## 0.6.0 (2026-02-18)

Full Changelog: [v0.5.0...v0.6.0](https://github.com/sentdm/sent-dm-php/compare/v0.5.0...v0.6.0)

### Features

* **api:** manual updates ([9323427](https://github.com/sentdm/sent-dm-php/commit/932342749a404a578e33197f96db275c5f033566))
* **api:** manual updates ([4431f76](https://github.com/sentdm/sent-dm-php/commit/4431f7632e01a09c30a070855f9637c38d4aba9c))
* **api:** manual updates ([e311a74](https://github.com/sentdm/sent-dm-php/commit/e311a7442015709e9119ae978af47fdc1bc5f4c7))

## 0.5.0 (2026-02-16)

Full Changelog: [v0.4.0...v0.5.0](https://github.com/sentdm/sent-dm-php/compare/v0.4.0...v0.5.0)

### Features

* **api:** manual updates ([4a5562a](https://github.com/sentdm/sent-dm-php/commit/4a5562add9477a3358a60cf23f45a6c9e16745cc))

## 0.4.0 (2026-02-10)

Full Changelog: [v0.3.0...v0.4.0](https://github.com/sentdm/sent-dm-php/compare/v0.3.0...v0.4.0)

### Features

* **api:** api update ([596184b](https://github.com/sentdm/sent-dm-php/commit/596184b88fd740050e97ee0516ef42328ef8481c))

## 0.3.0 (2026-02-04)

Full Changelog: [v0.2.2...v0.3.0](https://github.com/sentdm/sent-dm-php/compare/v0.2.2...v0.3.0)

### Features

* use `$_ENV` aware getenv helper ([fd90ce5](https://github.com/sentdm/sent-dm-php/commit/fd90ce5dfe166c4fc95f8eae14eb323867450ac1))


### Chores

* **internal:** php cs fixer should not be memory limited ([b39580a](https://github.com/sentdm/sent-dm-php/commit/b39580a339d376351d09bf27bc3984277a084978))

## 0.2.2 (2026-01-31)

Full Changelog: [v0.2.1...v0.2.2](https://github.com/sentdm/sent-dm-php/compare/v0.2.1...v0.2.2)

### Bug Fixes

* used redirect count instead of retry count in base client ([03e3921](https://github.com/sentdm/sent-dm-php/commit/03e392189b376b7db15d6feb04bb148510cd9095))

## 0.2.1 (2026-01-30)

Full Changelog: [v0.2.0...v0.2.1](https://github.com/sentdm/sent-dm-php/compare/v0.2.0...v0.2.1)

### Chores

* **internal:** ignore stainless-internal artifacts ([6225030](https://github.com/sentdm/sent-dm-php/commit/62250305adb0cafe5e29574bc9244da3850d53db))

## 0.2.0 (2026-01-28)

Full Changelog: [v0.1.0...v0.2.0](https://github.com/sentdm/sent-dm-php/compare/v0.1.0...v0.2.0)

### Features

* **api:** manual updates ([c911f5b](https://github.com/sentdm/sent-dm-php/commit/c911f5b43d5d11b2ca840bad5fc09633ab2e9dd5))

## 0.1.0 (2026-01-28)

Full Changelog: [v0.0.1...v0.1.0](https://github.com/sentdm/sent-dm-php/compare/v0.0.1...v0.1.0)

### Features

* **api:** manual updates ([04e7fc2](https://github.com/sentdm/sent-dm-php/commit/04e7fc2b7e177125311f4470482904d3dcc2153a))


### Chores

* sync repo ([e7459cf](https://github.com/sentdm/sent-dm-php/commit/e7459cf80e8d277ed419b62b1d1bef7953155be3))
* update SDK settings ([d32847a](https://github.com/sentdm/sent-dm-php/commit/d32847a3dfe4e7309ffc5792da3731692b19c809))
