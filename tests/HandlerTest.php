<?php

declare(strict_types=1);

namespace Celema\Session {
	function session_set_save_handler($handler, $registerShutdown = true): bool
	{
		return \Celema\Session\Tests\HandlerTest::sessionSetSaveHandlerResult(
			$handler,
			$registerShutdown,
		);
	}
}

namespace Celema\Session\Tests {
	use Celema\Session\RuntimeException;
	use Celema\Session\Session;
	use SessionHandler;

	final class HandlerTest extends TestCase
	{
		private static bool $forceHandlerFalse = false;

		public static function sessionSetSaveHandlerResult($handler, $registerShutdown): bool
		{
			if (self::$forceHandlerFalse) {
				return false;
			}

			return \session_set_save_handler($handler, (bool) $registerShutdown);
		}

		protected function tearDown(): void
		{
			self::$forceHandlerFalse = false;

			if (session_status() === PHP_SESSION_ACTIVE) {
				session_unset();
				session_destroy();
			}

			parent::tearDown();
		}

		public function testCustomHandler(): void
		{
			$handler = new TestSessionHandler();
			$session = new Session(name: 'custom', handler: $handler);
			$session->start();
			$session->set('test', 'value');

			self::assertSame('custom', $session->name());
			self::assertSame('value', $session->get('test'));
			self::assertTrue($handler->visited);

			$session->destroy();
		}

		public function testStartWithCustomHandlerIsIdempotent(): void
		{
			$session = new Session(handler: new TestSessionHandler());
			$session->start();
			$id = $session->id();

			$session->start();

			self::assertSame($id, $session->id());

			$session->destroy();
		}

		public function testCustomHandlerRejectsUnknownId(): void
		{
			session_id('unknown0000000000000000000000000');
			$session = new Session(handler: new TestSessionHandler());
			$session->start();

			self::assertNotSame('unknown0000000000000000000000000', $session->id());

			$session->destroy();
		}

		public function testHandlerWithoutIdValidationThrows(): void
		{
			$session = new Session(handler: new SessionHandler());

			$this->expectException(RuntimeException::class);
			$this->expectExceptionMessage(
				'Session handler must implement SessionUpdateTimestampHandlerInterface to support strict mode',
			);

			$session->start();
		}

		public function testHandlerWithoutIdValidationStartsWithoutStrictMode(): void
		{
			$session = new Session(['use_strict_mode' => false], handler: new SessionHandler());
			$session->start();

			self::assertTrue($session->active());

			$session->destroy();
		}

		public function testCustomHandlerSetupFailureThrows(): void
		{
			self::$forceHandlerFalse = true;
			$handler = new TestSessionHandler();
			$session = new Session(handler: $handler);

			$this->expectException(RuntimeException::class);
			$this->expectExceptionMessage('Session handler setup failed');

			$session->start();
		}
	}
}
