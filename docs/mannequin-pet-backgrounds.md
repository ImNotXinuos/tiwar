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

## Original references supplied for this feature

These are complete generated mannequin examples. The important part is the final `bg` query parameter; changing it changes the scene/background in TiWar's image renderer:

- Pet/background 4 (Tiger and Panther): `https://tiwar.ru/manekenimage/1/0/f/186/371/284/197/230/231/264/273/2628667735.w?bg=4`
- Pet/background 6 (Phoenix): `https://tiwar.ru/manekenimage/1/0/m/186/435/476/437/182/183/472/385/1949128771.w?bg=6`

The preview reference supplied alongside them is `https://tiwar.ru/images/preview/newcomp.jpg`. It is retained as a visual reference; its contents have not been verified as a standalone background file.

These URLs render a complete mannequin with its equipment, not separate background-only image files. They confirm the original parameter behavior and pet-to-`bg` mapping, but they are not interchangeable with clean background layers.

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

The repository currently has `images/maneken/1/bg/0.png` through `4.png`. Visual inspection of these files confirms that `bg/1.png` through `bg/4.png` are complete mannequin scene renders with the character already painted into the scene; they are not empty background plates. `bg/0.png` is byte-identical to `images/maneken/1.png`, the plain mannequin. The renderer therefore uses a selected scene PNG as the image canvas directly and overlays equipment only; it must not paint the base mannequin over those complete scene renders. There are no confirmed local files for pet backgrounds 5 and 6, and no confirmed local scene-mode files for `battle`, `arena`, `coliseum`, or `altars`.

Background lookup is gender-specific. The existing scene PNGs contain a complete character render, so reusing a scene from the other gender would show the wrong character. If the requested mode is missing in the selected gender's directory, the renderer falls back to that gender's `bg/0.png`; if that file is also absent, it uses the selected gender's plain mannequin base image. Equipment layers are then composited over the selected complete scene.

The supplied original generator URL is a dynamic render endpoint, not a set of static background-image URLs. The clone's `bg` parameter support is implemented in this PR; the original six scene layers still need to be identified separately before all six can be reproduced locally.
