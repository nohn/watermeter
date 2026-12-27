<?php
/**
 * Watermeter
 *
 * A tool for reading water meters
 *
 * PHP Version 8.3
 *
 * LICENCE: This program is free software: you can redistribute it and/or modify
 * it under the terms of the GNU Affero General Public License as published by
 * the Free Software Foundation, either version 3 of the License, or
 * (at your option) any later version.
 *
 * This program is distributed in the hope that it will be useful,
 * but WITHOUT ANY WARRANTY; without even the implied warranty of
 * MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
 * GNU Affero General Public License for more details.
 *
 * You should have received a copy of the GNU Affero General Public License
 * along with this program.  If not, see <http://www.gnu.org/licenses/>.
 *
 * @author    Sebastian Nohn <sebastian@nohn.net>
 * @copyright 2026 Sebastian Nohn
 * @license   http://www.fsf.org/licensing/licenses/agpl-3.0.html GNU Affero General Public License version 3.0
 */

use nohn\Watermeter\Reader;
use PHPUnit\Framework\TestCase;

class WatermeterReaderTest extends TestCase
{
    /**
     * @covers \nohn\Watermeter\Reader::readDigits
     * @covers \nohn\Watermeter\Reader::readGauges
     * @covers \nohn\Watermeter\Reader::getReadout
     * @covers \nohn\Watermeter\Reader::getValue
     * @covers \nohn\Watermeter\Reader::getOffset
     * @covers \nohn\Watermeter\Reader::getErrors
     * @covers \nohn\Watermeter\Reader::hasErrors
     * @covers \nohn\Watermeter\Reader::debugGauge
     */
    public function testReadout(): void
    {
        $reader = new Reader();
        $this->assertEquals("1189.3858", $reader->getReadout());
        $this->assertEquals(1189.3858, $reader->getValue());
        $this->assertEquals(0, $reader->getOffset());
        $this->assertEquals(array(), $reader->getErrors());
        $this->assertFalse($reader->hasErrors());
    }

    /**
     * @covers \nohn\Watermeter\Reader::readDigits
     * @covers \nohn\Watermeter\Reader::getReadout
     * @covers \nohn\Watermeter\Reader::getValue
     * @covers \nohn\Watermeter\Reader::getErrors
     * @covers \nohn\Watermeter\Reader::hasErrors
     */
    public function testReadoutPostDecimalDigitsWithLeadingZeros(): void
    {
        $config = array(
            'sourceImage' => __DIR__ . '/data/variants/8-decimal-digits.jpg',
            'sourceImageRotate' => 1,
            'sourceImageCropSizeX' => 750,
            'sourceImageCropSizeY' => 550,
            'sourceImageCropStartX' => 800,
            'sourceImageCropStartY' => 400,
            'sourceImageBrightness' => 30,
            'sourceImageContrast' => 50,
            'logging' => false,
            'postprocessing' => false,
            'digitDecolorization' => true,
            'digitalDigits' => array(
                1 => array('x' => 30, 'y' => 85, 'width' => 40, 'height' => 80),
                2 => array('x' => 95, 'y' => 85, 'width' => 40, 'height' => 80),
                3 => array('x' => 160, 'y' => 85, 'width' => 40, 'height' => 80),
                4 => array('x' => 230, 'y' => 85, 'width' => 40, 'height' => 80),
                5 => array('x' => 300, 'y' => 85, 'width' => 40, 'height' => 80),
            ),
            'postDecimalDigits' => array(
                1 => array('x' => 30, 'y' => 85, 'width' => 40, 'height' => 80),
                2 => array('x' => 95, 'y' => 85, 'width' => 40, 'height' => 80),
                3 => array('x' => 160, 'y' => 85, 'width' => 40, 'height' => 80),
            ),
            'maxThreshold' => 1.0,
        );

        $reader = new Reader(false, $config, 206.001);
        $this->assertEquals(206.002, $reader->getReadout());
        $this->assertEquals(206.002, $reader->getValue());
        $this->assertFalse($reader->hasErrors());
        $this->assertEquals(array(), $reader->getErrors());
    }

    /**
     * @covers \nohn\Watermeter\Reader::readDigits
     * @covers \nohn\Watermeter\Reader::getReadout
     * @covers \nohn\Watermeter\Reader::getValue
     * @covers \nohn\Watermeter\Reader::getErrors
     * @covers \nohn\Watermeter\Reader::hasErrors
     */
    public function testReadoutPostDecimalDigitsOcrFailingUsesDecimalLastValue(): void
    {
        $config = array(
            'sourceImage' => __DIR__ . '/data/variants/8-decimal-digits.jpg',
            'sourceImageRotate' => 1,
            'sourceImageCropSizeX' => 750,
            'sourceImageCropSizeY' => 550,
            'sourceImageCropStartX' => 800,
            'sourceImageCropStartY' => 400,
            'sourceImageBrightness' => 30,
            'sourceImageContrast' => 50,
            'logging' => false,
            'postprocessing' => false,
            'digitDecolorization' => true,
            'digitalDigits' => array(
                1 => array('x' => 30, 'y' => 85, 'width' => 40, 'height' => 80),
                2 => array('x' => 95, 'y' => 85, 'width' => 40, 'height' => 80),
                3 => array('x' => 160, 'y' => 85, 'width' => 40, 'height' => 80),
                4 => array('x' => 230, 'y' => 85, 'width' => 40, 'height' => 80),
                5 => array('x' => 300, 'y' => 85, 'width' => 40, 'height' => 80),
            ),
            'postDecimalDigits' => array(
                1 => array('x' => 0, 'y' => 0, 'width' => 1, 'height' => 1),
                2 => array('x' => 0, 'y' => 0, 'width' => 1, 'height' => 1),
                3 => array('x' => 0, 'y' => 0, 'width' => 1, 'height' => 1),
            ),
            'maxThreshold' => 1.0,
        );

        $reader = new Reader(false, $config, 206.032);
        $this->assertEquals(206.032, $reader->getReadout());
        $this->assertTrue($reader->hasErrors());
        $errors = $reader->getErrors();
        $this->assertArrayHasKey('readDigits(true) : !is_numeric()', $errors);
        $this->assertEquals('Could not interpret "". Using last known value 032', $errors['readDigits(true) : !is_numeric()']);
    }
}
