# Rehearsal: CompressionStage (home hero)

**Plan.** Home hero beside the headline, wide design 720×380 and a separate compact design at 358×370. Focal object: the Fastprune `/image` workspace window. Action: the user's own Upload and Optimize button then Download image. Payoff: 4.82 MB becomes 1.25 MB, 74% smaller. Left out: the rest of the product and the other three tools.

**Gold:** `upload` — kept the one-window file story, the file row that changes in place, an explicit action state machine and a loop that returns to the beginning. Changed: the scene is the Fastprune browser workspace, not a desktop file list; no drag ghost; the row is the file-shrink result.

**Beats:** ready → click Upload and Optimize → optimizing 8→100% → done (1.25 MB, 74% smaller) → click Download image → saved → click Compress another file → ready. About 11.5s, loop seam is the visible "Compress another file" press. **Poster:** the done frame (result and Download image).

**Captured:** Hallmark render tier at 1440×900, 1280×800, 1920×1080 and 1440 full (poster state, reduced motion), plus 375 full at the compact width. StageShow `film.mjs --still --gate` at 1440.

**Gate:** `film.mjs --still --gate` was **not green**. It caught and we fixed: framing (window left 2px short of the crop), a 15px SVG on a half-pixel (now 16), and an actions-row gap spill (the "Compress another file" control now sits in its own row). The remaining lines are six `kit override` warnings for kit parts that are not used in this scene (phone, toast, row) after the direct-import cleanup; the run also reports an `incomplete` 404 resource error. `--states` and motion frames were not run.

**Review:** No fresh-eye subagent review. Own read of the stills: one dominant window, the only big figure is the result, the result and Download image are the heaviest marks, no empty control is cropped.

**Assumptions:** sample values reuse the site's own sample (`hero-banner-4k.png`, 4.82 MB → 1.25 MB, 74%), not a claim.

**Unresolved:** StageShow gate's remaining kit-override warnings, an incomplete 404 report, and the film scale warning (before the hero stage was widened from 6 to 7 columns).

**Not checked:** the loop at 40–80 ms frames, `--states`, mobile interaction (the compact drawing was shot as the poster only), real-device playback.
