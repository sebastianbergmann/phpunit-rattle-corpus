--TEST--
An absolute cache directory is used as it is
--FILE--
<?php declare(strict_types=1);
require __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\RattleCorpus\FixtureProject;

$elsewhere = FixtureProject::create([]);
$project   = FixtureProject::create(['falsified'], ['cacheDirectory' => $elsewhere->directory() . '/cache']);

var_dump($project->runPhpunit(['--no-output']));

$elsewhere->printFilesIn($elsewhere->directory() . '/cache');
$project->printFilesIn($project->directory() . '/.rattle.cache');
--EXPECT--
int(2)
falsifiedtest-testisfalsifiedintwoways-1239dc19/corpus/68bc84d2d9ccbc9dc308a1f790ec1c7d4a34a92c2cf816fa86cc5f04267e01d0:
choice-sequence v1
1001
falsifiedtest-testisfalsifiedintwoways-1239dc19/corpus/7c1d9623cf64765e4eb0d5def3e07284bb1e626dc2c1e3e9460494a0a6880f9a:
choice-sequence v1
1000
The directory does not exist
