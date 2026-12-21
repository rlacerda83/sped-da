<?php

namespace NFePHP\DA\NFe;

class DanfeFactory
{
    private const TAX_REFORM_GROUPS = '/<(?:IBSCBS|IBSCBSTot|IS|ISTot)[\s>]/';

    public static function make(string $xml): Danfe
    {
        return self::hasTaxReformGroups($xml) ? new DanfeRtc($xml) : new Danfe($xml);
    }

    public static function hasTaxReformGroups(string $xml): bool
    {
        return preg_match(self::TAX_REFORM_GROUPS, $xml) === 1;
    }
}
