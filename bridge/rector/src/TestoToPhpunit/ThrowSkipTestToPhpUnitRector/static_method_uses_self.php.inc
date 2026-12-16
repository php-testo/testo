<?php

class SomeTest
{
    public function test()
    {
        self::requireDriver();
    }

    private static function requireDriver(): void
    {
        \extension_loaded('turbocov') or throw new \Testo\Core\Exception\SkipTest('turbocov is not loaded');
    }
}
-----
<?php

class SomeTest
{
    public function test()
    {
        self::requireDriver();
    }

    private static function requireDriver(): void
    {
        \extension_loaded('turbocov') or self::markTestSkipped('turbocov is not loaded');
    }
}
