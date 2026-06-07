<?php
namespace ApplicationTest\Entity;

use PHPUnit\Framework\TestCase;
use Application\Entity\Tag;
use Application\Entity\Post;

class TagTest extends TestCase
{
    private $tag;

    protected function setUp(): void
    {
        $this->tag = new Tag();
    }

    public function testConstructorInitializesPostsCollection()
    {
        $this->assertCount(0, $this->tag->getPosts());
    }

    public function testIdGetterSetter()
    {
        $this->assertNull($this->tag->getId());
        $this->tag->setId(5);
        $this->assertSame(5, $this->tag->getId());
    }

    public function testNameGetterSetter()
    {
        $this->assertNull($this->tag->getName());
        $this->tag->setName('php');
        $this->assertSame('php', $this->tag->getName());
    }

    public function testAddPost()
    {
        $post = new Post();
        $post->setTitle('Test Post');
        $this->tag->addPost($post);
        $this->assertCount(1, $this->tag->getPosts());
        $this->assertSame($post, $this->tag->getPosts()[0]);
    }

    public function testAddMultiplePosts()
    {
        $post1 = new Post();
        $post2 = new Post();
        $this->tag->addPost($post1);
        $this->tag->addPost($post2);
        $this->assertCount(2, $this->tag->getPosts());
    }
}
