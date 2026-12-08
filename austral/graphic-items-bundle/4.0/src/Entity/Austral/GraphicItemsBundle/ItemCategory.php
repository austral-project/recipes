<?php
/*
 * This file is autogenerate and part of the Austral GraphicItems package.
 *
 * (c) Austral <support@austral.dev>
 *
 * For the full copyright and license information, please view the LICENSE
 * file that was distributed with this source code.
 */

namespace App\Entity\Austral\GraphicItemsBundle;

use Austral\GraphicItemsBundle\Entity\ItemCategory as BaseItemCategory;

use Doctrine\ORM\Mapping as ORM;

/**
 * Austral Item Category Entity.
 *
 * @author Matthieu Beurel <matthieu@austral.dev>
 */
#[ORM\Table(name: "austral_graphic_items_item_category")]
#[ORM\Entity(repositoryClass: \Austral\GraphicItemsBundle\Repository\ItemCategoryRepository::class)]
#[ORM\HasLifecycleCallbacks]
class ItemCategory extends BaseItemCategory
{
}
