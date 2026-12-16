<?php

namespace App\View\Content;

class ContentList implements \Stringable
	{
	private readonly \App\Table\Story $storyTable;

	public function __construct(private readonly \App\View\Page $page, \App\Record\Blog $blog)
		{
		$this->storyTable = new \App\Table\Story();
		$today = \App\Tools\Date::todayString();
		$this->storyTable->setSelect('story.*');

		$this->storyTable->setJoin('blogItem');
		$this->storyTable->addJoin('blog', new \PHPFUI\ORM\Condition('blogItem.blogId', new \PHPFUI\ORM\Literal('blog.blogId')));
		$condition = new \PHPFUI\ORM\Condition('blog.blogId', $blog->blogId);

		$orCondition = new \PHPFUI\ORM\Condition('startDate', $today, new \PHPFUI\ORM\Operator\LessThanEqual());
		$orCondition->or('startDate', null);
		$condition->and($orCondition);

		$orCondition = new \PHPFUI\ORM\Condition('endDate', $today, new \PHPFUI\ORM\Operator\GreaterThanEqual());
		$orCondition->or('endDate', null);
		$condition->and($orCondition);

		if (! \App\Model\Session::isSignedIn())
			{
			$condition->and('blogItem.membersOnly', 0);
			}

		$this->storyTable->setWhere($condition);
		}

	public function __toString() : string
		{
		$headers = [
			'headline' => 'Headline',
			'author' => 'Author',
			'date' => 'Published',
			'lastEdited' => 'Last Edited',
		];

		$view = new \App\UI\ContinuousScrollTable($this->page, $this->storyTable);
		$record = $this->storyTable->getRecord();
		$view->addCustomColumn('headline', static fn (array $row) : \PHPFUI\Link => new \PHPFUI\Link('/Content/view/' . $row['storyId'], $row['headline'] ?? 'No Headline', false));

		$deleteColumn = [];

		if ($this->page->isAuthorized('Delete Content'))
			{
			$deleter = new \App\Model\DeleteRecord($this->page, $view, $this->storyTable, 'Are you sure you want to permanently delete this story?');
			$view->addCustomColumn('del', $deleter->columnCallback(...));
			$deleteColumn['del'] = 'Delete';
			}
		$view->setSortableColumns(\array_keys($headers))->setSearchColumns($headers)->setHeaders(\array_merge($headers, $deleteColumn));

		return $view;
		}
	}
