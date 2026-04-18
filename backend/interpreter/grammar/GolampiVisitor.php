<?php

/*
 * Generated from grammar/Golampi.g4 by ANTLR 4.13.2
 */

use Antlr\Antlr4\Runtime\Tree\ParseTreeVisitor;

/**
 * This interface defines a complete generic visitor for a parse tree produced by {@see GolampiParser}.
 */
interface GolampiVisitor extends ParseTreeVisitor
{
	/**
	 * Visit a parse tree produced by {@see GolampiParser::program()}.
	 *
	 * @param Context\ProgramContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitProgram(Context\ProgramContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::functionDecl()}.
	 *
	 * @param Context\FunctionDeclContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFunctionDecl(Context\FunctionDeclContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::paramList()}.
	 *
	 * @param Context\ParamListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParamList(Context\ParamListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::param()}.
	 *
	 * @param Context\ParamContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParam(Context\ParamContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::returnType()}.
	 *
	 * @param Context\ReturnTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReturnType(Context\ReturnTypeContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::typeSpec()}.
	 *
	 * @param Context\TypeSpecContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTypeSpec(Context\TypeSpecContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::arrayType()}.
	 *
	 * @param Context\ArrayTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayType(Context\ArrayTypeContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::primitiveType()}.
	 *
	 * @param Context\PrimitiveTypeContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrimitiveType(Context\PrimitiveTypeContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::block()}.
	 *
	 * @param Context\BlockContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBlock(Context\BlockContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::statement()}.
	 *
	 * @param Context\StatementContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStatement(Context\StatementContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::repeatStmt()}.
	 *
	 * @param Context\RepeatStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRepeatStmt(Context\RepeatStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::varDeclStmt()}.
	 *
	 * @param Context\VarDeclStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitVarDeclStmt(Context\VarDeclStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::constDeclStmt()}.
	 *
	 * @param Context\ConstDeclStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitConstDeclStmt(Context\ConstDeclStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::shortVarDeclStmt()}.
	 *
	 * @param Context\ShortVarDeclStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitShortVarDeclStmt(Context\ShortVarDeclStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::assignmentStmt()}.
	 *
	 * @param Context\AssignmentStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignmentStmt(Context\AssignmentStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::leftValue()}.
	 *
	 * @param Context\LeftValueContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitLeftValue(Context\LeftValueContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::assignOp()}.
	 *
	 * @param Context\AssignOpContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAssignOp(Context\AssignOpContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::incDecStmt()}.
	 *
	 * @param Context\IncDecStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIncDecStmt(Context\IncDecStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::ifStmt()}.
	 *
	 * @param Context\IfStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIfStmt(Context\IfStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::switchStmt()}.
	 *
	 * @param Context\SwitchStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSwitchStmt(Context\SwitchStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::caseClause()}.
	 *
	 * @param Context\CaseClauseContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitCaseClause(Context\CaseClauseContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::defaultClause()}.
	 *
	 * @param Context\DefaultClauseContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitDefaultClause(Context\DefaultClauseContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::forStmt()}.
	 *
	 * @param Context\ForStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForStmt(Context\ForStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::forInit()}.
	 *
	 * @param Context\ForInitContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForInit(Context\ForInitContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::shortVarDeclInFor()}.
	 *
	 * @param Context\ShortVarDeclInForContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitShortVarDeclInFor(Context\ShortVarDeclInForContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::forPost()}.
	 *
	 * @param Context\ForPostContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitForPost(Context\ForPostContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::returnStmt()}.
	 *
	 * @param Context\ReturnStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReturnStmt(Context\ReturnStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::breakStmt()}.
	 *
	 * @param Context\BreakStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitBreakStmt(Context\BreakStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::continueStmt()}.
	 *
	 * @param Context\ContinueStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitContinueStmt(Context\ContinueStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::expressionStmt()}.
	 *
	 * @param Context\ExpressionStmtContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExpressionStmt(Context\ExpressionStmtContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::idList()}.
	 *
	 * @param Context\IdListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIdList(Context\IdListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::expressionList()}.
	 *
	 * @param Context\ExpressionListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitExpressionList(Context\ExpressionListContext $context);

	/**
	 * Visit a parse tree produced by the `typeOfExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\TypeOfExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTypeOfExpr(Context\TypeOfExprContext $context);

	/**
	 * Visit a parse tree produced by the `lenExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\LenExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitLenExpr(Context\LenExprContext $context);

	/**
	 * Visit a parse tree produced by the `trueLitExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\TrueLitExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitTrueLitExpr(Context\TrueLitExprContext $context);

	/**
	 * Visit a parse tree produced by the `falseLitExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\FalseLitExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFalseLitExpr(Context\FalseLitExprContext $context);

	/**
	 * Visit a parse tree produced by the `referenceExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ReferenceExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitReferenceExpr(Context\ReferenceExprContext $context);

	/**
	 * Visit a parse tree produced by the `stringLitExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\StringLitExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitStringLitExpr(Context\StringLitExprContext $context);

	/**
	 * Visit a parse tree produced by the `mulDivModExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\MulDivModExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitMulDivModExpr(Context\MulDivModExprContext $context);

	/**
	 * Visit a parse tree produced by the `funcCallExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\FuncCallExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFuncCallExpr(Context\FuncCallExprContext $context);

	/**
	 * Visit a parse tree produced by the `parenExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ParenExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitParenExpr(Context\ParenExprContext $context);

	/**
	 * Visit a parse tree produced by the `arrayLitExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ArrayLitExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayLitExpr(Context\ArrayLitExprContext $context);

	/**
	 * Visit a parse tree produced by the `joinExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\JoinExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitJoinExpr(Context\JoinExprContext $context);

	/**
	 * Visit a parse tree produced by the `unaryMinusExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\UnaryMinusExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitUnaryMinusExpr(Context\UnaryMinusExprContext $context);

	/**
	 * Visit a parse tree produced by the `appendExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\AppendExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAppendExpr(Context\AppendExprContext $context);

	/**
	 * Visit a parse tree produced by the `arrayAccess` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\ArrayAccessContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayAccess(Context\ArrayAccessContext $context);

	/**
	 * Visit a parse tree produced by the `relExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\RelExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRelExpr(Context\RelExprContext $context);

	/**
	 * Visit a parse tree produced by the `runeLitExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\RuneLitExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitRuneLitExpr(Context\RuneLitExprContext $context);

	/**
	 * Visit a parse tree produced by the `addSubExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\AddSubExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAddSubExpr(Context\AddSubExprContext $context);

	/**
	 * Visit a parse tree produced by the `dereferenceExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\DereferenceExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitDereferenceExpr(Context\DereferenceExprContext $context);

	/**
	 * Visit a parse tree produced by the `intLitExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\IntLitExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIntLitExpr(Context\IntLitExprContext $context);

	/**
	 * Visit a parse tree produced by the `printlnExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\PrintlnExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitPrintlnExpr(Context\PrintlnExprContext $context);

	/**
	 * Visit a parse tree produced by the `orExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\OrExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitOrExpr(Context\OrExprContext $context);

	/**
	 * Visit a parse tree produced by the `floatLitExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\FloatLitExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitFloatLitExpr(Context\FloatLitExprContext $context);

	/**
	 * Visit a parse tree produced by the `nowExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\NowExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNowExpr(Context\NowExprContext $context);

	/**
	 * Visit a parse tree produced by the `nilLitExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\NilLitExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNilLitExpr(Context\NilLitExprContext $context);

	/**
	 * Visit a parse tree produced by the `eqExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\EqExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitEqExpr(Context\EqExprContext $context);

	/**
	 * Visit a parse tree produced by the `notExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\NotExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitNotExpr(Context\NotExprContext $context);

	/**
	 * Visit a parse tree produced by the `substrExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\SubstrExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitSubstrExpr(Context\SubstrExprContext $context);

	/**
	 * Visit a parse tree produced by the `idExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\IdExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitIdExpr(Context\IdExprContext $context);

	/**
	 * Visit a parse tree produced by the `andExpr` labeled alternative
	 * in {@see GolampiParser::expression()}.
	 *
	 * @param Context\AndExprContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitAndExpr(Context\AndExprContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::argumentList()}.
	 *
	 * @param Context\ArgumentListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArgumentList(Context\ArgumentListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::arrayLiteral()}.
	 *
	 * @param Context\ArrayLiteralContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayLiteral(Context\ArrayLiteralContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::arrayInitList()}.
	 *
	 * @param Context\ArrayInitListContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayInitList(Context\ArrayInitListContext $context);

	/**
	 * Visit a parse tree produced by {@see GolampiParser::arrayInitItem()}.
	 *
	 * @param Context\ArrayInitItemContext $context The parse tree.
	 *
	 * @return mixed The visitor result.
	 */
	public function visitArrayInitItem(Context\ArrayInitItemContext $context);
}