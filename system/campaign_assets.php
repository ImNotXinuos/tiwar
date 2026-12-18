<?php
/**
 * Resolve a campaign boss image from the local asset directory.
 *
 * New licensed assets can be placed at:
 *   /images/campaign/monsters/{bossId}/{normal|hit-1|hit-2|death}.jpg
 *
 * Until those files are present, the original in-repository boss artwork is
 * used as a fallback. No remote hotlinking or source-site asset copying.
 */
function campaign_monster_image_src($bossId, $bossStat)
{
    $bossId = (int)$bossId;
    $bossStat = (int)$bossStat;

    if ($bossId < 1 || $bossId > 18) {
        return '/images/campaign/bot.png';
    }

    $states = array(
        1 => 'normal',
        2 => 'hit-1',
        3 => 'hit-2',
        4 => 'death'
    );

    if (!isset($states[$bossStat])) {
        $bossStat = 1;
    }

    $newAsset = 'images/campaign/monsters/'.$bossId.'/'.$states[$bossStat].'.jpg';
    if (is_file(__DIR__.'/../'.$newAsset)) {
        return '/'.$newAsset;
    }

    $legacyAsset = 'images/campaign/boss/'.$bossId.'/'.$bossStat.'.jpg';
    if (is_file(__DIR__.'/../'.$legacyAsset)) {
        return '/'.$legacyAsset;
    }

    return '/images/campaign/bot.png';
}
