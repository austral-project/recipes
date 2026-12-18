<?php

/*
 * This file is part of the Austral Website Bundle package.
 *
 * (c) Austral <support@austral.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace App\Handler;

use Austral\WebsiteBundle\Handler\WebsiteHandler as BaseWebsiteHandler;

/**
 * Austral Website Handler of the application.
 *
 * Set in austral_website.handler. For a page: pageBefore(), initPageEntity<short class name of the object>() when it
 * exists (initPageEntityPage() for a Page), init(), then pageAfter(). The dependencies come by the constructor, after
 * the arguments of the parent; a state of the request is forgotten in reset() (call parent::reset()).
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 */
class WebsiteHandler extends BaseWebsiteHandler
{
  /**
   * pageBefore
   * First step of every page.
   *
   * @return void
   */
  protected function pageBefore(): void
  {
  }

  /**
   * initPageEntityPage
   * Step of the pages whose object is a Page.
   *
   * @return void
   */
  protected function initPageEntityPage(): void
  {
  }

  /**
   * init
   * Step of every page, after initPageEntity<class>().
   *
   * @return void
   */
  protected function init(): void
  {
  }

  /**
   * pageAfter
   * Last step of every page.
   *
   * @return void
   */
  protected function pageAfter(): void
  {
  }
}
