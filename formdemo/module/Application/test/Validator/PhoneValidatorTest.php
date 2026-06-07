<?php
namespace ApplicationTest\Validator;

use PHPUnit\Framework\TestCase;
use Application\Validator\PhoneValidator;

class PhoneValidatorTest extends TestCase
{
    public function testSetFormatInvalidThrowsException()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid format argument passed.');
        new PhoneValidator(['format' => 'invalid']);
    }

    public function testValidIntlNumber()
    {
        $validator = new PhoneValidator(['format' => PhoneValidator::PHONE_FORMAT_INTL]);
        $this->assertTrue($validator->isValid('1 (808) 456-7890'));
    }

    public function testInvalidIntlNumberTooShort()
    {
        $validator = new PhoneValidator(['format' => PhoneValidator::PHONE_FORMAT_INTL]);
        $this->assertFalse($validator->isValid('456-7890'));
    }

    public function testInvalidIntlNumberWrongFormat()
    {
        $validator = new PhoneValidator(['format' => PhoneValidator::PHONE_FORMAT_INTL]);
        $this->assertFalse($validator->isValid('18084567890'));
    }

    public function testIntlValidationSetsErrorMessage()
    {
        $validator = new PhoneValidator(['format' => PhoneValidator::PHONE_FORMAT_INTL]);
        $validator->isValid('bad');
        $messages = $validator->getMessages();
        $this->assertArrayHasKey(PhoneValidator::INVALID_FORMAT_INTL, $messages);
    }

    public function testValidLocalNumber()
    {
        $validator = new PhoneValidator(['format' => PhoneValidator::PHONE_FORMAT_LOCAL]);
        $this->assertTrue($validator->isValid('333-7777'));
    }

    public function testInvalidLocalNumberTooLong()
    {
        $validator = new PhoneValidator(['format' => PhoneValidator::PHONE_FORMAT_LOCAL]);
        $this->assertFalse($validator->isValid('1-333-7777'));
    }

    public function testInvalidLocalNumberWrongFormat()
    {
        $validator = new PhoneValidator(['format' => PhoneValidator::PHONE_FORMAT_LOCAL]);
        $this->assertFalse($validator->isValid('3337777'));
    }

    public function testLocalValidationSetsErrorMessage()
    {
        $validator = new PhoneValidator(['format' => PhoneValidator::PHONE_FORMAT_LOCAL]);
        $validator->isValid('bad');
        $messages = $validator->getMessages();
        $this->assertArrayHasKey(PhoneValidator::INVALID_FORMAT_LOCAL, $messages);
    }

    public function testFormatConstants()
    {
        $this->assertSame('local', PhoneValidator::PHONE_FORMAT_LOCAL);
        $this->assertSame('intl', PhoneValidator::PHONE_FORMAT_INTL);
    }

    public function testDefaultFormatIsIntl()
    {
        $validator = new PhoneValidator();
        $this->assertTrue($validator->isValid('1 (808) 456-7890'));
    }
}
