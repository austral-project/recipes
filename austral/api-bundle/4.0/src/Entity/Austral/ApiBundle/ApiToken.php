<?php

/*
 * This file is part of the Austral Api Bundle package.
 *
 * (c) Austral <support@austral.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

declare(strict_types=1);

namespace App\Entity\Austral\ApiBundle;

use Austral\ApiBundle\Entity\ApiToken as BaseApiToken;
use Austral\ApiBundle\Repository\ApiTokenRepository;
use Doctrine\ORM\Mapping as ORM;

/**
 * Austral Api Token Entity.
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 */
#[ORM\Table(name: 'austral_api_token')]
#[ORM\Entity(repositoryClass: ApiTokenRepository::class)]
class ApiToken extends BaseApiToken
{
}
