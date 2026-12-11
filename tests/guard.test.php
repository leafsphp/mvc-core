<?php

// Leaf Guard: app code that rebuilds what Leaf ships gets caught

beforeEach(function () {
    $this->sandbox = sandboxApp();
    mkdir($this->sandbox . '/app/support', 0777, true);
});

afterEach(function () {
    removeSandbox($this->sandbox);
    putenv('LEAF_GUARD');
    putenv('APP_ENV');
    putenv('APP_DEBUG');
    unset($_ENV['LEAF_GUARD'], $_ENV['APP_ENV'], $_ENV['APP_DEBUG']);
});

function guardFile(string $sandbox, string $body): string
{
    $file = "$sandbox/app/support/Store.php";
    file_put_contents($file, "<?php\n\n$body\n");

    return $file;
}

test('a raw PDO connection is reported', function () {
    $file = guardFile($this->sandbox, '$pdo = new PDO("sqlite::memory:");' . "\n" . '$other = new \PDO("sqlite::memory:");');

    $findings = \Leaf\Guard::scanFile($file);

    expect($findings)->toHaveCount(2)
        ->and($findings[0]['rule'])->toBe('database')
        ->and($findings[0]['line'])->toBe(3)
        ->and($findings[0]['advice'])->toContain('g:model');
});

test('hand-rolled cookies, sessions and request superglobals are reported', function (string $code, string $rule) {
    $findings = \Leaf\Guard::scanFile(guardFile($this->sandbox, $code));

    expect($findings)->toHaveCount(1)
        ->and($findings[0]['rule'])->toBe($rule);
})->with([
    ['setcookie("owner", "abc");', 'cookie'],
    ['$owner = $_COOKIE["owner"] ?? "";', 'cookie'],
    ['session_start();', 'session'],
    ['$user = $_SESSION["user"];', 'session'],
    ['$name = $_POST["name"];', 'request'],
    ['$page = $_GET["page"];', 'request'],
]);

test('comments, strings, methods and constants are left alone', function () {
    $file = guardFile($this->sandbox, implode("\n", [
        '// new PDO("x"); setcookie("a"); $_SESSION',
        '$text = "new PDO and setcookie(";',
        '$mode = PDO::FETCH_ASSOC;',
        '$jar->setcookie("a");',
        'Jar::setcookie("a");',
        'class Jar { function setcookie($a) {} }',
        '$rows = db()->select("apps")->all();',
        '$owner = request()->cookies("owner");',
    ]));

    expect(\Leaf\Guard::scanFile($file))->toBe([]);
});

test('a leaf-ignore comment skips the line it is on or the line below', function () {
    $file = guardFile($this->sandbox, implode("\n", [
        '$legacy = new PDO("x"); // leaf-ignore: the legacy billing box',
        '// leaf-ignore: same box',
        '$again = new PDO("x");',
        '$caught = new PDO("x");',
    ]));

    $findings = \Leaf\Guard::scanFile($file);

    expect($findings)->toHaveCount(1)
        ->and($findings[0]['line'])->toBe(6);
});

test('enforce stops a debug app and stays quiet in production', function () {
    guardFile($this->sandbox, '$pdo = new PDO("sqlite::memory:");');

    putenv('APP_DEBUG=true');
    putenv('APP_ENV=development');

    expect(fn () => \Leaf\Guard::enforce($this->sandbox . '/app'))
        ->toThrow(\RuntimeException::class, 'app/support/Store.php:3');

    putenv('APP_ENV=production');
    \Leaf\Guard::enforce($this->sandbox . '/app');

    putenv('APP_ENV=development');
    putenv('LEAF_GUARD=false');
    \Leaf\Guard::enforce($this->sandbox . '/app');

    expect(true)->toBeTrue();
});

test('enforce sees a file fixed after the last scan', function () {
    $file = guardFile($this->sandbox, '$pdo = new PDO("sqlite::memory:");');

    putenv('APP_DEBUG=true');
    putenv('APP_ENV=development');

    expect(fn () => \Leaf\Guard::enforce($this->sandbox . '/app'))->toThrow(\RuntimeException::class);

    file_put_contents($file, "<?php\n\n\$rows = db()->select('apps')->all();\n");
    clearstatcache();

    \Leaf\Guard::enforce($this->sandbox . '/app');

    expect(true)->toBeTrue();
});

test('php leaf guard exits 1 with the fix, and 0 on a clean app', function () {
    [$exit, $output] = mvc($this->sandbox, 'guard');

    expect($exit)->toBe(0);

    guardFile($this->sandbox, 'setcookie("owner", "abc");');

    [$exit, $output] = mvc($this->sandbox, 'guard');

    expect($exit)->toBe(1)
        ->and($output)->toContain('app/support/Store.php:3')
        ->and($output)->toContain('response()->withCookie');
});
