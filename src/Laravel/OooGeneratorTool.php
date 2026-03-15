<?php

declare(strict_types=1);

namespace URLCV\OooGenerator\Laravel;

use App\Tools\Contracts\ToolInterface;

class OooGeneratorTool implements ToolInterface
{
    public function slug(): string
    {
        return 'ooo-generator';
    }

    public function name(): string
    {
        return 'Out-of-Office Generator (Unhinged Edition)';
    }

    public function summary(): string
    {
        return 'Generate out-of-office replies in three flavours: professional, passive-aggressive, and fully feral.';
    }

    public function descriptionMd(): ?string
    {
        return <<<'MD'
## Out-of-Office Generator (Unhinged Edition)

Going on leave? Set your OOO like a professional… or don't. This tool generates out-of-office auto-replies in **three escalating tones**:

- **Professional** — Clean, polished, HR-approved. The kind your manager would smile at.
- **Passive-aggressive** — Technically fine. Emotionally devastating. Reads between the lines.
- **Feral** — Unhinged. Chaotic. The OOO you *wish* you could set. Boundaries have left the chat.

### How it works

1. Enter your name, return date, and (optionally) a backup contact
2. Pick a reason — holiday, sick, "mental health day", or the ever-popular "none of your business"
3. Choose your vibe
4. Hit generate — everything runs in your browser, no data sent anywhere

### Use cases

- Actually setting your OOO (the professional one, presumably)
- Sending the passive-aggressive version to your group chat for laughs
- Screenshots for social media content that absolutely slaps
- Catharsis
MD;
    }

    public function categories(): array
    {
        return ['text', 'productivity'];
    }

    public function tags(): array
    {
        return ['out-of-office', 'email', 'humour', 'writing', 'generator'];
    }

    public function inputSchema(): array
    {
        return [];
    }

    public function run(array $input): array
    {
        return [];
    }

    public function mode(): string
    {
        return 'frontend';
    }

    public function isAsync(): bool
    {
        return false;
    }

    public function isPublic(): bool
    {
        return true;
    }

    public function frontendView(): ?string
    {
        return 'ooo-generator::ooo-generator';
    }

    public function rateLimitPerMinute(): int
    {
        return 30;
    }

    public function cacheTtlSeconds(): int
    {
        return 0;
    }

    public function sortWeight(): int
    {
        return 85;
    }
}
