<?php
declare(strict_types=1);

/** Brings a database created by an earlier version up to date. Each step runs once. */
const SCHEMA_VERSION = 2;

function upgrade_schema(): void
{
    if ((int) setting('schema_version') >= SCHEMA_VERSION) {
        return;
    }
    // 2: pictures for medicines
    if (!val("SELECT 1 FROM information_schema.columns WHERE table_schema=DATABASE() AND table_name='medicines' AND column_name='image'")) {
        db()->exec('ALTER TABLE medicines ADD COLUMN image VARCHAR(60) NULL AFTER description');
    }
    save_setting('schema_version', (string) SCHEMA_VERSION);
}
