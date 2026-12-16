<?php

namespace TheCodingMachine\FluidSchema;

use PHPUnit\Framework\TestCase;

class CommentTest extends TestCase
{

    public function testRemoveAnnotation()
    {
        $comment = new Comment(<<<EOF
Foo bar

@Yop
@Yop("toto")
@Yop ()
@Yop
@Foo
EOF
);
        $this->assertTrue($comment->hasAnnotation('Yop'));
        $this->assertTrue($comment->hasAnnotation('@Yop'));
        $comment->removeAnnotation('Yop');
        $this->assertFalse($comment->hasAnnotation('Yop'));
        $this->assertFalse($comment->hasAnnotation('@Yop'));
        $this->assertSame(<<<EOF
Foo bar

@Foo
EOF
            , $comment->getComment());
    }

    public function testAddAnnotation()
    {
        $comment = new Comment(<<<EOF
Foo
@Yop
EOF
        );
        $comment->addAnnotation('Yop', true);
        $this->assertSame(<<<EOF
Foo
@Yop(true)
EOF
            , $comment->getComment());
    }

    public function testRemoveAttribute()
    {
        $comment = new Comment(<<<EOF
Foo bar

#[Yop]
#[Yop('toto')]
#[Yop ()]
#[Yop(name: 'toto')]
#[YopYop]
#[Foo]
EOF
);
        $this->assertTrue($comment->hasAttribute('Yop'));
        $this->assertTrue($comment->hasAttribute('#[Yop]'));
        $comment->removeAttribute('Yop');
        $this->assertFalse($comment->hasAttribute('Yop'));
        $this->assertFalse($comment->hasAttribute('#[Yop]'));
        $this->assertTrue($comment->hasAttribute('YopYop'));
        $this->assertSame(<<<EOF
Foo bar

#[YopYop]
#[Foo]
EOF
            , $comment->getComment());
    }

    public function testAttributeDoesNotMatchAnnotation()
    {
        $comment = new Comment(<<<EOF
@Yop
#[Foo]
EOF
        );
        $this->assertFalse($comment->hasAttribute('Yop'));
        $this->assertFalse($comment->hasAnnotation('Foo'));
        $comment->removeAttribute('Yop');
        $this->assertTrue($comment->hasAnnotation('Yop'));
    }

    public function testAddAttribute()
    {
        $comment = new Comment(<<<EOF
Foo
#[Yop]
EOF
        );
        $comment->addAttribute('Yop', true);
        $this->assertSame(<<<EOF
Foo
#[Yop(true)]
EOF
            , $comment->getComment());
    }

    public function testAddAttributeWithoutReplace()
    {
        $comment = new Comment('Foo');
        $comment->addAttribute('#[Yop]', ['name' => 'a'], false);
        $comment->addAttribute('Yop', ['name' => 'b'], false);
        $this->assertSame(<<<EOF
Foo
#[Yop(name: 'a')]
#[Yop(name: 'b')]
EOF
            , $comment->getComment());
    }

    public function testAddAttributeExplicitNull()
    {
        $comment = new Comment('');
        $comment->addAttribute('Yop', null, true, true);
        $comment->addAttribute('Bar');
        $this->assertSame("\n#[Yop(null)]\n#[Bar]", $comment->getComment());
    }
}
