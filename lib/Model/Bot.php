<?php

declare(strict_types=1);

/**
 * SPDX-FileCopyrightText: 2025 Agenda Bot Contributors
 * SPDX-License-Identifier: AGPL-3.0-or-later
 */

namespace OCA\AgendaBot\Model;

class Bot {
	public const SUPPORTED_LANGUAGES = [
		'en',        // English
		'de',        // German informal "Du" (NEW - following Nextcloud standard)
		'de_DE',     // German formal "Sie" (NEW - explicit formal variant)
		'pl', 		// Polish
	];
}
