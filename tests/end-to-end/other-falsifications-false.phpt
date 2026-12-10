--TEST--
Only the choice sequence of the minimal counterexample of a falsified property is stored when the parameter otherFalsifications is false
--FILE--
<?php declare(strict_types=1);
require __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\RattleCorpus\FixtureProject;

$project = FixtureProject::create(['falsified'], ['otherFalsifications' => 'false']);

var_dump($project->runPhpunit(['--no-output']));

$project->printFilesIn($project->directory() . '/.rattle.cache');
--EXPECT--
int(2)
falsifiedtest-testisfalsifiedintwoways-1239dc19/corpus/68bc84d2d9ccbc9dc308a1f790ec1c7d4a34a92c2cf816fa86cc5f04267e01d0:
choice-sequence v1
1001
