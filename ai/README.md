# ai/

The Leaf 5 agent skill, shipped with mvc-core so coding agents can read it from `vendor/leafs/mvc-core/ai/` without a network call.

- `SKILL.md` is the entry point an agent loads.
- `references/` holds the topic files `SKILL.md` points to.

## Where it comes from

The Leaf docs repo is the source of truth. These files are copies. Don't edit them here: a hand edit in this folder is overwritten the next time they are synced, and `vendor/` copies drift from the docs.

## How to update

1. Change the skill in the docs repo.
2. Copy `SKILL.md` and `references/` from the docs repo into this folder, replacing what's here.
3. Open a PR against mvc-core. The next release carries the new copy into every project.
