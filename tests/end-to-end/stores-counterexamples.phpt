--TEST--
The choice sequences of the minimal counterexample of a falsified property and of the other ways in which it was falsified are stored in the corpus of the property
--FILE--
<?php declare(strict_types=1);
require __DIR__ . '/../../vendor/autoload.php';

use PHPUnit\RattleCorpus\FixtureProject;

$project = FixtureProject::create(['falsified']);

var_dump($project->runPhpunit(['--no-output']));

// the minimal counterexample is 1001, the simplest counterexample that
// falsified the property in another way is 1000
$project->printFilesIn($project->directory() . '/.rattle.cache');
--EXPECT--
int(2)
falsifiedtest-testisfalsifiedintwoways-1239dc19/corpus/68bc84d2d9ccbc9dc308a1f790ec1c7d4a34a92c2cf816fa86cc5f04267e01d0:
choice-sequence v1
1001
falsifiedtest-testisfalsifiedintwoways-1239dc19/corpus/7c1d9623cf64765e4eb0d5def3e07284bb1e626dc2c1e3e9460494a0a6880f9a:
choice-sequence v1
1000
