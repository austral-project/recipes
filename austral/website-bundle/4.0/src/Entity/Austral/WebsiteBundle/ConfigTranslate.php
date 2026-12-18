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

use Austral\WebsiteBundle\Entity\ConfigTranslate as BaseConfigTranslate;
use Austral\WebsiteBundle\Repository\ConfigTranslateRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Austral ConfigTranslate Entity.
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 *
 * @extends BaseConfigTranslate<object>
 */
#[ORM\Table(name: 'austral_website_config_translate')]
#[ORM\Entity(repositoryClass: ConfigTranslateRepository::class)]
#[ORM\HasLifecycleCallbacks]
class ConfigTranslate extends BaseConfigTranslate
{
}
