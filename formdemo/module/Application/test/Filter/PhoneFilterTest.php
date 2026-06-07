<?php
namespace ApplicationTest\Filter;

use PHPUnit\Framework\TestCase;
use Application\Filter\PhoneFilter;

class PhoneFilterTest extends TestCase
{
    public function testDefaultFormatIsInternational()
    {
        $filter = new PhoneFilter();
        // Default format produces international output
        $result = $filter->filter('18084567890');
        $this->assertSame('1 (808) 456-7890', $result);
    }

    public function testSetFormatLocal()
    {
        $filter = new PhoneFilter(['format' => PhoneFilter::PHONE_FORMAT_LOCAL]);
        $this->assertSame('local', PhoneFilter::PHONE_FORMAT_LOCAL);
    }

    public function testSetFormatIntl()
    {
        $filter = new PhoneFilter(['format' => PhoneFilter::PHONE_FORMAT_INTL]);
        $this->assertSame('intl', PhoneFilter::PHONE_FORMAT_INTL);
    }

    public function testSetFormatInvalidThrowsException()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid format argument passed.');
        new PhoneFilter(['format' => 'invalid']);
    }

    public function testFilterIntlFormat()
    {
        $filter = new PhoneFilter(['format' => PhoneFilter::PHONE_FORMAT_INTL]);
        $result = $filter->filter('18084567890');
        $this->assertSame('1 (808) 456-7890', $result);
    }

    public function testFilterIntlFormatStripsNonDigits()
    {
        $filter = new PhoneFilter(['format' => PhoneFilter::PHONE_FORMAT_INTL]);
        $result = $filter->filter('1-808-456-7890');
        $this->assertSame('1 (808) 456-7890', $result);
    }

    public function testFilterIntlFormatPadsShortNumbers()
    {
        $filter = new PhoneFilter(['format' => PhoneFilter::PHONE_FORMAT_INTL]);
        $result = $filter->filter('4567890');
        $this->assertSame('0 (000) 456-7890', $result);
    }

    public function testFilterLocalFormat()
    {
        $filter = new PhoneFilter(['format' => PhoneFilter::PHONE_FORMAT_LOCAL]);
        $result = $filter->filter('3337777');
        $this->assertSame('333-7777', $result);
    }

    public function testFilterLocalFormatStripsNonDigits()
    {
        $filter = new PhoneFilter(['format' => PhoneFilter::PHONE_FORMAT_LOCAL]);
        $result = $filter->filter('333-7777');
        $this->assertSame('333-7777', $result);
    }

    public function testFilterLocalFormatPadsShortNumbers()
    {
        $filter = new PhoneFilter(['format' => PhoneFilter::PHONE_FORMAT_LOCAL]);
        $result = $filter->filter('77');
        $this->assertSame('000-0077', $result);
    }

    public function testFilterReturnsNonScalarUnchanged()
    {
        $filter = new PhoneFilter();
        $input = ['not', 'scalar'];
        $this->assertSame($input, $filter->filter($input));
    }

    public function testFilterReturnsEmptyStringUnchanged()
    {
        $filter = new PhoneFilter();
        $this->assertSame('', $filter->filter(''));
    }
}
