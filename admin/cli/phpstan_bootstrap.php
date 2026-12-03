<?php
// This file is part of Moodle - http://moodle.org/
//
// Moodle is free software: you can redistribute it and/or modify
// it under the terms of the GNU General Public License as published by
// the Free Software Foundation, either version 3 of the License, or
// (at your option) any later version.
//
// Moodle is distributed in the hope that it will be useful,
// but WITHOUT ANY WARRANTY; without even the implied warranty of
// MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
// GNU General Public License for more details.
//
// You should have received a copy of the GNU General Public License
// along with Moodle.  If not, see <http://www.gnu.org/licenses/>.

/**
 * Point PHPStan to the autoloader
 *
 * @package    core
 * @subpackage cli
 * @copyright  2023 Te Pūkenga – New Zealand Institute of Skills and Technology
 * @author     James Calder
 * @license    http://www.gnu.org/copyleft/gpl.html GNU GPL v3 or later (or CC BY-SA v4 or later)
 */

define('CLI_SCRIPT', true);
define('CLI_SCRIPT_PHPSTAN', true);

require_once(__DIR__ . '/../../config.php');
require_once(__DIR__ . '/../../public/lib/classes/component.php');

spl_autoload_register('core_component::classloader');
