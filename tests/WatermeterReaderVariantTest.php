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
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;
use function PHPUnit\Framework\assertEmpty;
use function PHPUnit\Framework\assertNotEmpty;

class WatermeterReaderVariantTest extends TestCase
{
    private static $variants = array(
        'demo' => array(
            'lastValue' => 819.7668,
            'expectedReadout' => 819.7797,
            'expectedValue' => 819.7797,
            'hasErrors' => false,
            'expectedErrors' => false,
            'config' => array(
                'logging' => false,
                'maxThreshold' => 0.1,
                'sourceImage' => __DIR__ . '/../public/demo/demo.jpg',
                'sourceImageBrightness' => false,
                'sourceImageContrast' => false,
                'sourceImageEqualize' => false,
                'postprocessing' => true,
                'digitalDigits' => array(
                    '1' => array('x' => 222, 'y' => 373, 'width' => 36, 'height' => 58),
                    '2' => array('x' => 280, 'y' => 373, 'width' => 36, 'height' => 58),
                    '3' => array('x' => 335, 'y' => 373, 'width' => 36, 'height' => 58),
                    '4' => array('x' => 390, 'y' => 373, 'width' => 36, 'height' => 58),
                    '5' => array('x' => 443, 'y' => 373, 'width' => 36, 'height' => 58),
                ),
                'analogGauges' => array(
                    '1' => array('x' => 560, 'y' => 468, 'width' => 142, 'height' => 148),
                    '2' => array('x' => 493, 'y' => 628, 'width' => 142, 'height' => 148),
                    '3' => array('x' => 331, 'y' => 695, 'width' => 142, 'height' => 148),
                    '4' => array('x' => 165, 'y' => 626, 'width' => 142, 'height' => 148),
                ),
            ),
        ),
        'demo_offset_one_off_pass' => array(
            'lastValue' => 819.6798,
            'expectedReadout' => 819.7797,
            'expectedValue' => 819.7797,
            'hasErrors' => false,
            'expectedErrors' => array(),
            'config' => array(
                'logging' => false,
                'maxThreshold' => 0.1,
                'sourceImage' => __DIR__ . '/../public/demo/demo.jpg',
                'sourceImageBrightness' => false,
                'sourceImageContrast' => false,
                'sourceImageEqualize' => false,
                'postprocessing' => true,
                'digitalDigits' => array(
                    '1' => array('x' => 222, 'y' => 373, 'width' => 36, 'height' => 58),
                    '2' => array('x' => 280, 'y' => 373, 'width' => 36, 'height' => 58),
                    '3' => array('x' => 335, 'y' => 373, 'width' => 36, 'height' => 58),
                    '4' => array('x' => 390, 'y' => 373, 'width' => 36, 'height' => 58),
                    '5' => array('x' => 443, 'y' => 373, 'width' => 36, 'height' => 58),
                ),
                'analogGauges' => array(
                    '1' => array('x' => 560, 'y' => 468, 'width' => 142, 'height' => 148),
                    '2' => array('x' => 493, 'y' => 628, 'width' => 142, 'height' => 148),
                    '3' => array('x' => 331, 'y' => 695, 'width' => 142, 'height' => 148),
                    '4' => array('x' => 165, 'y' => 626, 'width' => 142, 'height' => 148),
                ),
            ),
        ),
        'demo_offset_one_off_fail' => array(
            'lastValue' => 819.6796,
            'expectedReadout' => 819.6796,
            'expectedValue' => 819.6796,
            'hasErrors' => true,
            'expectedErrors' => array(
                'getReadout() : is_numeric()' => true,
                'getReadout() : increasing' => true,
                'value' => 819.7797,
                'lastValue' => 819.6796,
                'delta' => 0.10009999999999764,
            ),
            'config' => array(
                'logging' => false,
                'maxThreshold' => 0.1,
                'sourceImage' => __DIR__ . '/../public/demo/demo.jpg',
                'sourceImageBrightness' => false,
                'sourceImageContrast' => false,
                'sourceImageEqualize' => false,
                'postprocessing' => true,
                'digitalDigits' => array(
                    '1' => array('x' => 222, 'y' => 373, 'width' => 36, 'height' => 58),
                    '2' => array('x' => 280, 'y' => 373, 'width' => 36, 'height' => 58),
                    '3' => array('x' => 335, 'y' => 373, 'width' => 36, 'height' => 58),
                    '4' => array('x' => 390, 'y' => 373, 'width' => 36, 'height' => 58),
                    '5' => array('x' => 443, 'y' => 373, 'width' => 36, 'height' => 58),
                ),
                'analogGauges' => array(
                    '1' => array('x' => 560, 'y' => 468, 'width' => 142, 'height' => 148),
                    '2' => array('x' => 493, 'y' => 628, 'width' => 142, 'height' => 148),
                    '3' => array('x' => 331, 'y' => 695, 'width' => 142, 'height' => 148),
                    '4' => array('x' => 165, 'y' => 626, 'width' => 142, 'height' => 148),
                ),
            ),
        ),
        'regular1' =>
            array(
                'lastValue' => 1189.1668,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 1189.2776,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular1_with_offset' =>
            array(
                'lastValue' => 1189.1668,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 3189.2776,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'offsetValue' => 2000,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular1_with_negative_offset' =>
            array(
                'lastValue' => 1189.1668,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 189.2776,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'offsetValue' => -1000,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular1_decreasing' =>
            array(
                'lastValue' => 1189.2777,
                'expectedReadout' => 1189.2777,
                'expectedValue' => 1189.2777,
                'hasErrors' => true,
                'expectedErrors' => array(
                    'getReadout() : is_numeric()' => true,
                    'getReadout() : increasing' => false,
                    'value' => 1189.2776,
                    'lastValue' => 1189.2777,
                    'delta' => -0.00010000000020227162
                ),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular2_ocr_failing' =>
            array(
                'lastValue' => 1189.1668,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 1189.2776,
                'hasErrors' => true,
                'expectedErrors' => array(
                    'readDigits() : !is_numeric()' => 'Could not interpret "". Using last known value 1189'
                ),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/2.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular2_with_brightness_contrast' =>
            array(
                'lastValue' => 1189.1668,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 1189.2776,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/2.jpg',
                    'sourceImageBrightness' => '30',
                    'sourceImageContrast' => '50',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular3_with_full_image_processing' =>
            array(
                'lastValue' => 1189.2668,
                'expectedReadout' => 1189.3858,
                'expectedValue' => 1189.3858,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/3.jpg',
                    'sourceImageRotate' => '-3',
                    'sourceImageCropSizeX' => '650',
                    'sourceImageCropSizeY' => '600',
                    'sourceImageCropStartX' => '890',
                    'sourceImageCropStartY' => '1360',
                    'sourceImageBrightness' => '30',
                    'sourceImageContrast' => '50',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular4_with_ocr_passing' =>
            array(
                'lastValue' => 1189.9216,
                'expectedReadout' => 1189.9244,
                'expectedValue' => 1189.9244,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/4.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular5_with_ocr_failing_smaller' =>
            array(
                'lastValue' => 1189.9216,
                'expectedReadout' => 1189.9216,
                'expectedValue' => 1189.9216,
                'hasErrors' => true,
                'expectedErrors' => array(
                    'getReadout() : is_numeric()' => true,
                    'getReadout() : increasing' => false,
                    'value' => 1183.9244,
                    'lastValue' => 1189.9216,
                    'delta' => -5.997199999999793,
                ),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/5.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular6_with_ocr_failing_larger' =>
            array(
                'lastValue' => 1189.9244,
                'expectedReadout' => 1189.9244,
                'expectedValue' => 1189.9244,
                'hasErrors' => true,
                'expectedErrors' => array(
                    'getReadout() : is_numeric()' => true,
                    'getReadout() : increasing' => true,
                    'value' => 41189.9249,
                    'lastValue' => 1189.9244,
                    'delta' => 40000.000499999995,
                ),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/6.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular7_with_ocr_completely_failing' =>
            array(
                'lastValue' => 1189.9383,
                'expectedReadout' => 1189.9594,
                'expectedValue' => 1189.9594,
                'hasErrors' => true,
                'expectedErrors' => array(
                    'readDigits() : !is_numeric()' => 'Could not interpret "". Using last known value 1189'
                ),
                'config' => array(
                    'maxThreshold' => '0.2',
                    'sourceImage' => __DIR__ . '/data/variants/7.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                ),
            ),
        'regular8_post_decimal_colored_digits' =>
            array(
                'lastValue' => 206.9227,
                'expectedReadout' => 206.9228,
                'expectedValue' => 206.9228,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => '0.002',
                    'sourceImage' => __DIR__ . '/data/variants/8-decimal-digits.jpg',
                    'sourceImageRotate' => '1',
                    'sourceImageCropSizeX' => '750',
                    'sourceImageCropSizeY' => '550',
                    'sourceImageCropStartX' => '800',
                    'sourceImageCropStartY' => '400',
                    'sourceImageBrightness' => '30',
                    'sourceImageContrast' => '50',
                    'logging' => false,
                    'postprocessing' => false,
                    'digitDecolorization' => true,
                    'digitalDigits' =>
                        array(
                            1 =>
                                array(
                                    'x' => '30',
                                    'y' => '85',
                                    'width' => '40',
                                    'height' => '80',
                                ),
                            2 =>
                                array(
                                    'x' => '95',
                                    'y' => '85',
                                    'width' => '40',
                                    'height' => '80',
                                ),
                            3 =>
                                array(
                                    'x' => '160',
                                    'y' => '85',
                                    'width' => '40',
                                    'height' => '80',
                                ),
                            4 =>
                                array(
                                    'x' => '230',
                                    'y' => '85',
                                    'width' => '40',
                                    'height' => '80',
                                ),
                            5 =>
                                array(
                                    'x' => '300',
                                    'y' => '85',
                                    'width' => '40',
                                    'height' => '80',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '490',
                                    'y' => '300',
                                    'width' => '215',
                                    'height' => '205',
                                ),
                        ),
                    'postDecimalDigits' =>
                        array(
                            1 =>
                                array(
                                    'x' => '375',
                                    'y' => '85',
                                    'width' => '40',
                                    'height' => '80',
                                ),
                            2 =>
                                array(
                                    'x' => '445',
                                    'y' => '85',
                                    'width' => '40',
                                    'height' => '80',
                                ),
                            3 =>
                                array(
                                    'x' => '520',
                                    'y' => '85',
                                    'width' => '40',
                                    'height' => '80',
                                ),
                        ),
                ),
            ),
        'inverted9' =>
            array(
                'lastValue' => 364595.0,
                'expectedReadout' => 364596.0,
                'expectedValue' => 364596.0,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => '1.0',
                    'sourceImage' => __DIR__ . '/data/variants/9-inverse.jpg',
                    'sourceImageRotate' => '1',
                    'sourceImageCropSizeX' => '700',
                    'sourceImageCropSizeY' => '300',
                    'sourceImageCropStartX' => '300',
                    'sourceImageCropStartY' => '210',
                    'sourceImageBrightness' => '5',
                    'sourceImageContrast' => '75',
                    'logging' => false,
                    'postprocessing' => false,
                    'digitDecolorization' => true,
                    'digitalDigitsInversion' => true,
                    'digitalDigits' =>
                        array(
                            1 =>
                                array(
                                    'x' => '210',
                                    'y' => '70',
                                    'width' => '40',
                                    'height' => '48',
                                ),
                            2 =>
                                array(
                                    'x' => '280',
                                    'y' => '70',
                                    'width' => '40',
                                    'height' => '48',
                                ),
                            3 =>
                                array(
                                    'x' => '350',
                                    'y' => '70',
                                    'width' => '40',
                                    'height' => '48',
                                ),
                            4 =>
                                array(
                                    'x' => '415',
                                    'y' => '70',
                                    'width' => '40',
                                    'height' => '48',
                                ),
                            5 =>
                                array(
                                    'x' => '480',
                                    'y' => '70',
                                    'width' => '40',
                                    'height' => '48',
                                ),
                            6 =>
                                array(
                                    'x' => '545',
                                    'y' => '70',
                                    'width' => '40',
                                    'height' => '48',
                                ),
                        ),
                    'analogGauges' =>
                        array(),
                    'postDecimalDigits' =>
                        array(),
                ),
            ),
        '10_without_gauges_or_digits' => array(
            'lastValue' => 1834,
            'expectedReadout' => 1835,
            'expectedValue' => 1835,
            'hasErrors' => false,
            'expectedErrors' => array(),
            'config' =>
                array(
                    'logging' => false,
                    'maxThreshold' => '1',
                    'sourceImage' => __DIR__ . '/data/variants/10.png',
                    'sourceImageRotate' => '1',
                    'sourceImageCropSizeX' => '500',
                    'sourceImageCropSizeY' => '65',
                    'sourceImageCropStartX' => '830',
                    'sourceImageCropStartY' => '300',
                    'sourceImageBrightness' => '30',
                    'sourceImageContrast' => '50',
                    'postprocessing' => false,
                    'digitalDigits' =>
                        array(
                            1 =>
                                array(
                                    'x' => '80',
                                    'y' => '0',
                                    'width' => '45',
                                    'height' => '65',
                                ),
                            2 =>
                                array(
                                    'x' => '145',
                                    'y' => '0',
                                    'width' => '45',
                                    'height' => '65',
                                ),
                            3 =>
                                array(
                                    'x' => '210',
                                    'y' => '0',
                                    'width' => '45',
                                    'height' => '65',
                                ),
                            4 =>
                                array(
                                    'x' => '275',
                                    'y' => '0',
                                    'width' => '45',
                                    'height' => '65',
                                ),
                        ),
                    'analogGauges' => NULL,
                    'sourceImageEqualize' => true,
                    'digitDecolorization' => true,
                    'offsetValue' => '',
                    'postDecimalDigits' => NULL,
                ),
        ),
        'gh-issue-133' => array(
            'lastValue' => 239,
            'expectedReadout' => 240,
            'expectedValue' => 240,
            'hasErrors' => false,
            'expectedErrors' => array(),
            'config' => array(
                'logging' => false,
                'maxThreshold' => '1.0',
                'sourceImage' => __DIR__ . '/data/variants/11-gh-issue-133.png',
                'sourceImageRotate' => '0',
                'sourceImageCropSizeX' => '0',
                'sourceImageCropSizeY' => '0',
                'sourceImageCropStartX' => '0',
                'sourceImageCropStartY' => '0',
                'sourceImageBrightness' => '0',
                'sourceImageContrast' => '0',
                'postprocessing' => false,
                'digitalDigits' => array(
                    1 =>
                        array (
                            'x' => '280',
                            'y' => '188',
                            'width' => '20',
                            'height' => '45',
                        ),
                    2 =>
                        array (
                            'x' => '300',
                            'y' => '188',
                            'width' => '20',
                            'height' => '45',
                        ),
                    3 =>
                        array (
                            'x' => '330',
                            'y' => '188',
                            'width' => '20',
                            'height' => '45',
                        ),
                ),
                'analogGauges' => array(),
                'offsetValue' => '',
                'postDecimalDigits' => array(),
                'sourceImageEqualize' => false,
                'digitDecolorization' => false,
                'digitalDigitsInversion' => true,
            ),
        ),
        'regular1_decreasing_rejected' =>
            array(
                'lastValue' => 1190.2776,
                'expectedReadout' => 1190.2776,
                'expectedValue' => 1190.2776,
                'hasErrors' => true,
                'expectedErrors' => array(
                    array('getReadout() : allowDecreasing' => false)
                ),
                'config' => array(
                    'maxThreshold' => 10,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                    'allowDecreasing' => false,
                ),
            ),
        'regular1_decreasing_allowed' =>
            array(
                'lastValue' => 1190.2776,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 1189.2776,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => 10,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                    'allowDecreasing' => true,
                ),
            ),
        'regular1_increasing_allowed_with_decreasing_flag' =>
            array(
                'lastValue' => 1000.0,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 1189.2776,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => 1000,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 =>
                                array(
                                    'x' => '189',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            3 =>
                                array(
                                    'x' => '249',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            4 =>
                                array(
                                    'x' => '304',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                            5 =>
                                array(
                                    'x' => '364',
                                    'y' => '47',
                                    'width' => '36',
                                    'height' => '58',
                                ),
                        ),
                    'analogGauges' =>
                        array(
                            1 =>
                                array(
                                    'x' => '488',
                                    'y' => '146',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            2 =>
                                array(
                                    'x' => '419',
                                    'y' => '314',
                                    'width' => '148',
                                    'height' => '150',
                                ),
                            3 =>
                                array(
                                    'x' => '250',
                                    'y' => '384',
                                    'width' => '148',
                                    'height' => '155',
                                ),
                            4 =>
                                array(
                                    'x' => '73',
                                    'y' => '310',
                                    'width' => '150',
                                    'height' => '155',
                                ),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                    'allowDecreasing' => true,
                ),
            ),
        'threshold_increase_within' =>
            array(
                'lastValue' => 1189.0776,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 1189.2776,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => 0.2,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 => array('x' => '189', 'y' => '47', 'width' => '36', 'height' => '58'),
                            3 => array('x' => '249', 'y' => '47', 'width' => '36', 'height' => '58'),
                            4 => array('x' => '304', 'y' => '47', 'width' => '36', 'height' => '58'),
                            5 => array('x' => '364', 'y' => '47', 'width' => '36', 'height' => '58'),
                        ),
                    'analogGauges' =>
                        array(
                            1 => array('x' => '488', 'y' => '146', 'width' => '148', 'height' => '150'),
                            2 => array('x' => '419', 'y' => '314', 'width' => '148', 'height' => '150'),
                            3 => array('x' => '250', 'y' => '384', 'width' => '148', 'height' => '155'),
                            4 => array('x' => '73', 'y' => '310', 'width' => '150', 'height' => '155'),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                    'allowDecreasing' => false,
                ),
            ),
        'threshold_increase_above' =>
            array(
                'lastValue' => 1189.0676,
                'expectedReadout' => 1189.0676,
                'expectedValue' => 1189.0676,
                'hasErrors' => true,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => 0.2,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 => array('x' => '189', 'y' => '47', 'width' => '36', 'height' => '58'),
                            3 => array('x' => '249', 'y' => '47', 'width' => '36', 'height' => '58'),
                            4 => array('x' => '304', 'y' => '47', 'width' => '36', 'height' => '58'),
                            5 => array('x' => '364', 'y' => '47', 'width' => '36', 'height' => '58'),
                        ),
                    'analogGauges' =>
                        array(
                            1 => array('x' => '488', 'y' => '146', 'width' => '148', 'height' => '150'),
                            2 => array('x' => '419', 'y' => '314', 'width' => '148', 'height' => '150'),
                            3 => array('x' => '250', 'y' => '384', 'width' => '148', 'height' => '155'),
                            4 => array('x' => '73', 'y' => '310', 'width' => '150', 'height' => '155'),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                    'allowDecreasing' => false,
                ),
            ),
        'threshold_decrease_within' =>
            array(
                'lastValue' => 1189.4776,
                'expectedReadout' => 1189.2776,
                'expectedValue' => 1189.2776,
                'hasErrors' => false,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => 0.2,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 => array('x' => '189', 'y' => '47', 'width' => '36', 'height' => '58'),
                            3 => array('x' => '249', 'y' => '47', 'width' => '36', 'height' => '58'),
                            4 => array('x' => '304', 'y' => '47', 'width' => '36', 'height' => '58'),
                            5 => array('x' => '364', 'y' => '47', 'width' => '36', 'height' => '58'),
                        ),
                    'analogGauges' =>
                        array(
                            1 => array('x' => '488', 'y' => '146', 'width' => '148', 'height' => '150'),
                            2 => array('x' => '419', 'y' => '314', 'width' => '148', 'height' => '150'),
                            3 => array('x' => '250', 'y' => '384', 'width' => '148', 'height' => '155'),
                            4 => array('x' => '73', 'y' => '310', 'width' => '150', 'height' => '155'),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                    'allowDecreasing' => true,
                ),
            ),
        'threshold_decrease_above' =>
            array(
                'lastValue' => 1189.4876,
                'expectedReadout' => 1189.4876,
                'expectedValue' => 1189.4876,
                'hasErrors' => true,
                'expectedErrors' => array(),
                'config' => array(
                    'maxThreshold' => 0.2,
                    'sourceImage' => __DIR__ . '/data/variants/1.jpg',
                    'digitalDigits' =>
                        array(
                            2 => array('x' => '189', 'y' => '47', 'width' => '36', 'height' => '58'),
                            3 => array('x' => '249', 'y' => '47', 'width' => '36', 'height' => '58'),
                            4 => array('x' => '304', 'y' => '47', 'width' => '36', 'height' => '58'),
                            5 => array('x' => '364', 'y' => '47', 'width' => '36', 'height' => '58'),
                        ),
                    'analogGauges' =>
                        array(
                            1 => array('x' => '488', 'y' => '146', 'width' => '148', 'height' => '150'),
                            2 => array('x' => '419', 'y' => '314', 'width' => '148', 'height' => '150'),
                            3 => array('x' => '250', 'y' => '384', 'width' => '148', 'height' => '155'),
                            4 => array('x' => '73', 'y' => '310', 'width' => '150', 'height' => '155'),
                        ),
                    'logging' => false,
                    'postprocessing' => false,
                    'allowDecreasing' => true,
                ),
            ),
        // Issue #98: the rollers show 00000.182 and the pointer is between 8 and 9. The pointer has such a strange format, that I don't want to support it now
        'sensus620' => array(
            'lastValue' => 0.181,
            // The pointer has such a strange format, that I don't want to support it now
            'expectedReadout' => 0.182,
            // The pointer has such a strange format, that I don't want to support it now
            'expectedValue' => 0.182,
            'hasErrors' => false,
            'expectedErrors' => array(),
            'config' => array(
                'logging' => false,
                'sourceImage' => __DIR__ . '/data/variants/sensus620.jpg',
                // Preserve the contrast between the light digits and the red rollers.
                'digitDecolorization' => false,
                'digitalDigitsInversion' => true,
                'postprocessing' => false,
                'digitalDigits' => array(
                    1 => array('x' => 139, 'y' => 239, 'width' => 30, 'height' => 39),
                    2 => array('x' => 184, 'y' => 239, 'width' => 30, 'height' => 39),
                    3 => array('x' => 230, 'y' => 239, 'width' => 30, 'height' => 39),
                    4 => array('x' => 275, 'y' => 239, 'width' => 30, 'height' => 39),
                    5 => array('x' => 320, 'y' => 239, 'width' => 30, 'height' => 39),
                ),
                'postDecimalDigits' => array(
                    1 => array('x' => 367, 'y' => 236, 'width' => 25, 'height' => 41),
                    2 => array('x' => 402, 'y' => 236, 'width' => 25, 'height' => 41),
                    3 => array('x' => 440, 'y' => 238, 'width' => 25, 'height' => 41),
                ),
// The pointer has such a strange format, that I don't want to support it now
//                'analogGauges' => array(
//                    1 => array('x' => 322, 'y' => 446, 'width' => 138, 'height' => 138),
//                ),
            ),
        ),

    );

    public static function variants(): iterable
    {
        foreach (self::$variants as $variant_id => $variant) {
            yield $variant_id => array($variant_id, $variant);
        }
    }

    #[DataProvider('variants')]
    public function testVariants(string $variant_id, array $variant): void
    {
        $reader = new Reader(false, $variant['config'], $variant['lastValue']);
        $readout = $reader->getReadout();
        $actualValue = $reader->getValue();
        $actualErrors = $reader->getErrors();
        $actualHasErrors = $reader->hasErrors();
        $this->assertEqualsWithDelta($variant['expectedReadout'], $readout, 0.00001, 'Readout mismatch for variant ' . $variant_id);
        $this->assertEqualsWithDelta($variant['expectedValue'], $actualValue, 0.00001, 'Value mismatch for variant ' . $variant_id);
        $this->assertEquals($variant['hasErrors'], $actualHasErrors, 'Error flag mismatch for variant ' . $variant_id);
        if (!$actualHasErrors) {
            assertEmpty($actualErrors, 'Errors should be empty for variant ' . $variant_id);
        } else {
            assertNotEmpty($actualErrors, 'Errors should not be empty for variant ' . $variant_id);
            # $this->assertContains($variant['expectedErrors'], $actualErrors, 'Errors mismatch for variant ' . $variant_id);
        }
    }
}
