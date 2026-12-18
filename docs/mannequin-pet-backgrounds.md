# Mannequin backgrounds and pet mapping

The mannequin image endpoint accepts the existing equipment URL plus a query parameter:

`/manekenImage/{gender}/{w1}/{w2}/{w3}/{w4}/{w5}/{w6}/{w7}/{w8}/?bg=4`

The selected main pet in `player_pets` supplies the numeric `bg` value on the player profile.

## Pet mapping

| bg | Pet |
|---:|---|
| 1 | Dragon |
| 2 | Hydra |
| 3 | Cerberus |
| 4 | Beast (tiger and panther) |
| 5 | Griffin |
| 6 | Phoenix |

The renderer also accepts the aliases `dragon`, `hydra`, `cerberus`, `beast`, `tiger`, `panther`, `griffin`, and `phoenix`.

Named scene modes are accepted as `battle`, `arena`, `coliseum`, and `altars`. Their local files, when supplied, are expected at `images/maneken/{gender}/bg/{mode}.png`.

## Existing pet image references

The six pet catalog entries already contain public image references under:

- `https://tiwar.ru/images/pets/dragon/big.png`
- `https://tiwar.ru/images/pets/hydra/big.png`
- `https://tiwar.ru/images/pets/cerberus/big.png`
- `https://tiwar.ru/images/pets/beast/big.png`
- `https://tiwar.ru/images/pets/griffin/big.png`
- `https://tiwar.ru/images/pets/phoenix/big.png`

These are the pet portrait images used by the pet catalog, not confirmed character-background images. The dynamic `/petimage/pet.w?... ` references are also pet renderings, not verified mannequin backgrounds. They must not be silently substituted for the scene backgrounds.

## Local background asset status

The repository currently has `images/maneken/1/bg/0.png` through `4.png`. There are no confirmed local files for pet backgrounds 5 and 6, no corresponding `images/maneken/0/bg/` directory, and no confirmed local scene-mode files for `battle`, `arena`, `coliseum`, or `altars`.

Until the correct background assets are provided or otherwise authorized for use, missing backgrounds fall back to `bg/0.png` and then to the original mannequin base image. This keeps the character and equipment rendering functional without inventing or mislabeling artwork.
