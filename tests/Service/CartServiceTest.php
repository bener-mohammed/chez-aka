<?php

namespace App\Tests\Service;

use App\Repository\ProductRepository;
use App\Service\CartService;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Session\Session;
use Symfony\Component\HttpFoundation\Session\Storage\MockArraySessionStorage;

final class CartServiceTest extends TestCase
{
    private CartService $cartService;
    private ProductRepository $productRepository;
    private Session $session;

    protected function setUp(): void
    {
        $this->productRepository = $this->createMock(
            ProductRepository::class
        );

        $this->session = new Session(
            new MockArraySessionStorage()
        );

        $request = new Request();
        $request->setSession($this->session);

        $requestStack = new RequestStack();
        $requestStack->push($request);

        $this->cartService = new CartService(
            $requestStack,
            $this->productRepository
        );
    }

    public function testAddRejectsUnavailableProduct(): void
    {
        $this->productRepository
            ->expects(self::once())
            ->method('findOneAvailableForClickCollect')
            ->with(999)
            ->willReturn(null);

        self::assertFalse(
            $this->cartService->add(999)
        );

        self::assertSame(
            [],
            $this->cartService->getCart()
        );
    }

    public function testUpdateRejectsInvalidQuantity(): void
    {
        $this->productRepository
            ->expects(self::never())
            ->method('findOneAvailableForClickCollect');

        self::assertFalse(
            $this->cartService->update(1, 0)
        );

        self::assertFalse(
            $this->cartService->update(1, -2)
        );
    }

    public function testRemoveDeletesOnlySelectedProduct(): void
    {
        $this->productRepository
            ->expects(self::never())
            ->method('findOneAvailableForClickCollect');

        $this->session->set('click_collect_cart', [
            1 => 2,
            2 => 3,
        ]);

        $this->cartService->remove(1);

        self::assertSame(
            [2 => 3],
            $this->cartService->getCart()
        );
    }

    public function testClearEmptiesCart(): void
    {
        $this->productRepository
            ->expects(self::never())
            ->method('findOneAvailableForClickCollect');

        $this->session->set('click_collect_cart', [
            1 => 2,
        ]);

        $this->cartService->clear();

        self::assertSame(
            [],
            $this->cartService->getCart()
        );
    }

    public function testTotalQuantityIsCorrect(): void
    {
        $this->productRepository
            ->expects(self::never())
            ->method('findOneAvailableForClickCollect');

        $this->session->set('click_collect_cart', [
            1 => 2,
            2 => 3,
        ]);

        self::assertSame(
            5,
            $this->cartService->getTotalQuantity()
        );
    }
}
