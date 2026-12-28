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

namespace App\Entity\Austral\WebsiteBundle;

use Austral\ContentBlockBundle\Attribute\ContentBlockTarget;
use Austral\Contracts\Trash\TrashableInterface;
use Austral\WebsiteBundle\Entity\Page as BasePage;
use Austral\WebsiteBundle\Repository\PageRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Austral Page Entity.
 *
 * TrashableInterface: deleted in the admin, it goes to the trash when trash-bundle is installed; it changes nothing without it.
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 *
 * @extends BasePage<object>
 */
#[ORM\Table(name: 'austral_website_page')]
#[ORM\Entity(repositoryClass: PageRepository::class)]
#[ORM\HasLifecycleCallbacks]
#[ContentBlockTarget(label: 'pages.names.pagesManage.singular', object: true, link: true, orderBy: 'position')]
class Page extends BasePage implements TrashableInterface
{
  /**
   * {@inheritDoc}
   */
  public function getTranslateClassname(): string
  {
    return PageTranslate::class;
  }
}
