<?php declare(strict_types=1);
/*
 * This file is part of phpunit/rattle-corpus.
 *
 * (c) Sebastian Bergmann <sebastian@phpunit.de>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */
namespace PHPUnit\RattleCorpus\Fixture;

use DomainException;
use LengthException;
use PHPUnit\Framework\Attributes\Property;
use PHPUnit\Framework\TestCase;

final class FalsifiedTest extends TestCase
{
    /**
     * A value that is greater than 1000 falsifies the property, and so does
     * 1000, in another way. Shrinking tries 1000 whatever the seed is, as it
     * is the value below the minimal counterexample, and the examples that
     * are generated before the property is falsified are unlikely to be 1000.
     *
     * @param int<0, 1000000> $value
     */
    #[Property]
    public function testIsFalsifiedInTwoWays(int $value): void
    {
        if ($value > 1000) {
            throw new LengthException('too large');
        }

        if ($value === 1000) {
            throw new DomainException('is 1000');
        }

        $this->assertLessThan(1000, $value);
    }
}
