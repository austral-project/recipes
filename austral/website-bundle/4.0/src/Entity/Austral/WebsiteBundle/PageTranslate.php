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

use Austral\WebsiteBundle\Entity\PageTranslate as BasePageTranslate;
use Austral\WebsiteBundle\Repository\PageTranslateRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Austral PageTranslate Entity.
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 *
 * @extends BasePageTranslate<object>
 */
#[ORM\Table(name: 'austral_website_page_translate')]
#[ORM\Entity(repositoryClass: PageTranslateRepository::class)]
#[ORM\HasLifecycleCallbacks]
class PageTranslate extends BasePageTranslate
{
}
